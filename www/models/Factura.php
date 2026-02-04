<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/Producto.php';

class Factura {
    private $db;
    private $productoModel;

    public function __construct() {
        $this->db = getDB();
        $this->productoModel = new Producto();
    }

    /**
     * Obtener todas las facturas
     */
    public function getAll() {
        try {
            $stmt = $this->db->query("
                SELECT * FROM facturas 
                ORDER BY fecha DESC
            ");
            return $stmt->fetchAll();
        } catch(PDOException $e) {
            return ['error' => $e->getMessage()];
        }
    }

    /**
     * Obtener factura por ID con detalles
     */
    public function getById($id) {
        try {
            // Obtener factura
            $stmt = $this->db->prepare("SELECT * FROM facturas WHERE id = ?");
            $stmt->execute([$id]);
            $factura = $stmt->fetch();

            if (!$factura) {
                return null;
            }

            // Obtener detalles de la factura
            $stmt = $this->db->prepare("
                SELECT fd.*, p.nombre as producto_nombre, p.codigo as producto_codigo
                FROM factura_detalles fd
                INNER JOIN productos p ON fd.producto_id = p.id
                WHERE fd.factura_id = ?
            ");
            $stmt->execute([$id]);
            $factura['detalles'] = $stmt->fetchAll();

            return $factura;
        } catch(PDOException $e) {
            return ['error' => $e->getMessage()];
        }
    }

    /**
     * Crear nueva factura
     */
    public function create($data) {
        try {
            $this->db->beginTransaction();

            // Generar número de factura
            $numeroFactura = $this->generarNumeroFactura();

            // Calcular totales
            $subtotal = 0;
            foreach ($data['productos'] as $item) {
                $subtotal += $item['cantidad'] * $item['precio_unitario'];
            }

            $impuesto = $subtotal * ($data['impuesto_porcentaje'] ?? 0.18); // 18% por defecto
            $total = $subtotal + $impuesto;

            // Insertar factura
            $stmt = $this->db->prepare("
                INSERT INTO facturas (numero_factura, cliente_nombre, cliente_documento, subtotal, impuesto, total, estado) 
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([
                $numeroFactura,
                $data['cliente_nombre'] ?? 'Cliente General',
                $data['cliente_documento'] ?? '',
                $subtotal,
                $impuesto,
                $total,
                $data['estado'] ?? 'PAGADA'
            ]);

            $facturaId = $this->db->lastInsertId();

            // Insertar detalles y actualizar stock
            $stmtDetalle = $this->db->prepare("
                INSERT INTO factura_detalles (factura_id, producto_id, cantidad, precio_unitario, subtotal) 
                VALUES (?, ?, ?, ?, ?)
            ");

            foreach ($data['productos'] as $item) {
                $subtotalItem = $item['cantidad'] * $item['precio_unitario'];
                
                $stmtDetalle->execute([
                    $facturaId,
                    $item['producto_id'],
                    $item['cantidad'],
                    $item['precio_unitario'],
                    $subtotalItem
                ]);

                // Reducir stock del producto
                $this->productoModel->updateStock($item['producto_id'], -$item['cantidad']);
            }

            $this->db->commit();

            return [
                'success' => true,
                'id' => $facturaId,
                'numero_factura' => $numeroFactura,
                'message' => 'Factura creada exitosamente'
            ];

        } catch(PDOException $e) {
            $this->db->rollBack();
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Generar número de factura único
     */
    private function generarNumeroFactura() {
        $fecha = date('Ymd');
        $stmt = $this->db->query("SELECT COUNT(*) as count FROM facturas WHERE DATE(fecha) = DATE('now')");
        $result = $stmt->fetch();
        $consecutivo = str_pad($result['count'] + 1, 4, '0', STR_PAD_LEFT);
        return "FAC-{$fecha}-{$consecutivo}";
    }

    /**
     * Anular factura
     */
    public function anular($id) {
        try {
            $this->db->beginTransaction();

            // Obtener detalles de la factura
            $factura = $this->getById($id);
            
            if (!$factura || $factura['estado'] === 'ANULADA') {
                $this->db->rollBack();
                return ['success' => false, 'message' => 'Factura no encontrada o ya anulada'];
            }

            // Devolver stock de los productos
            foreach ($factura['detalles'] as $detalle) {
                $this->productoModel->updateStock($detalle['producto_id'], $detalle['cantidad']);
            }

            // Actualizar estado de la factura
            $stmt = $this->db->prepare("UPDATE facturas SET estado = 'ANULADA' WHERE id = ?");
            $stmt->execute([$id]);

            $this->db->commit();

            return [
                'success' => true,
                'message' => 'Factura anulada exitosamente'
            ];

        } catch(PDOException $e) {
            $this->db->rollBack();
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Obtener estadísticas de facturas
     */
    public function getEstadisticas($fechaInicio = null, $fechaFin = null) {
        try {
            $sql = "
                SELECT 
                    COUNT(*) as total_facturas,
                    SUM(CASE WHEN estado = 'PAGADA' THEN total ELSE 0 END) as total_ventas,
                    AVG(CASE WHEN estado = 'PAGADA' THEN total ELSE NULL END) as promedio_venta,
                    COUNT(CASE WHEN estado = 'ANULADA' THEN 1 END) as facturas_anuladas
                FROM facturas
            ";

            if ($fechaInicio && $fechaFin) {
                $sql .= " WHERE DATE(fecha) BETWEEN ? AND ?";
                $stmt = $this->db->prepare($sql);
                $stmt->execute([$fechaInicio, $fechaFin]);
            } else {
                $stmt = $this->db->query($sql);
            }

            return $stmt->fetch();
        } catch(PDOException $e) {
            return ['error' => $e->getMessage()];
        }
    }

    /**
     * Obtener productos más vendidos
     */
    public function getProductosMasVendidos($limite = 10) {
        try {
            $stmt = $this->db->prepare("
                SELECT 
                    p.id,
                    p.codigo,
                    p.nombre,
                    SUM(fd.cantidad) as total_vendido,
                    SUM(fd.subtotal) as total_ingresos
                FROM factura_detalles fd
                INNER JOIN productos p ON fd.producto_id = p.id
                INNER JOIN facturas f ON fd.factura_id = f.id
                WHERE f.estado = 'PAGADA'
                GROUP BY p.id, p.codigo, p.nombre
                ORDER BY total_vendido DESC
                LIMIT ?
            ");
            $stmt->execute([$limite]);
            return $stmt->fetchAll();
        } catch(PDOException $e) {
            return ['error' => $e->getMessage()];
        }
    }

    /**
     * Buscar facturas
     */
    public function search($termino) {
        try {
            $stmt = $this->db->prepare("
                SELECT * FROM facturas 
                WHERE numero_factura LIKE ? OR cliente_nombre LIKE ? OR cliente_documento LIKE ?
                ORDER BY fecha DESC
            ");
            $searchTerm = "%{$termino}%";
            $stmt->execute([$searchTerm, $searchTerm, $searchTerm]);
            return $stmt->fetchAll();
        } catch(PDOException $e) {
            return ['error' => $e->getMessage()];
        }
    }
}
?>
