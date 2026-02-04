<?php
require_once __DIR__ . '/../config/database.php';

class Producto {
    private $db;

    public function __construct() {
        $this->db = getDB();
    }

    /**
     * Obtener todos los productos
     */
    public function getAll() {
        try {
            $stmt = $this->db->query("
                SELECT * FROM productos 
                ORDER BY nombre ASC
            ");
            return $stmt->fetchAll();
        } catch(PDOException $e) {
            return ['error' => $e->getMessage()];
        }
    }

    /**
     * Obtener producto por ID
     */
    public function getById($id) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM productos WHERE id = ?");
            $stmt->execute([$id]);
            return $stmt->fetch();
        } catch(PDOException $e) {
            return ['error' => $e->getMessage()];
        }
    }

    /**
     * Obtener producto por código
     */
    public function getByCodigo($codigo) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM productos WHERE codigo = ?");
            $stmt->execute([$codigo]);
            return $stmt->fetch();
        } catch(PDOException $e) {
            return ['error' => $e->getMessage()];
        }
    }

    /**
     * Buscar productos
     */
    public function search($termino) {
        try {
            $stmt = $this->db->prepare("
                SELECT * FROM productos 
                WHERE nombre LIKE ? OR codigo LIKE ? OR descripcion LIKE ?
                ORDER BY nombre ASC
            ");
            $searchTerm = "%{$termino}%";
            $stmt->execute([$searchTerm, $searchTerm, $searchTerm]);
            return $stmt->fetchAll();
        } catch(PDOException $e) {
            return ['error' => $e->getMessage()];
        }
    }

    /**
     * Crear nuevo producto
     */
    public function create($data) {
        try {
            $stmt = $this->db->prepare("
                INSERT INTO productos (codigo, nombre, descripcion, precio, stock, stock_minimo) 
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            
            $result = $stmt->execute([
                $data['codigo'],
                $data['nombre'],
                $data['descripcion'] ?? '',
                $data['precio'],
                $data['stock'] ?? 0,
                $data['stock_minimo'] ?? 5
            ]);

            if ($result) {
                return [
                    'success' => true,
                    'id' => $this->db->lastInsertId(),
                    'message' => 'Producto creado exitosamente'
                ];
            }
            return ['success' => false, 'message' => 'Error al crear producto'];
        } catch(PDOException $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Actualizar producto
     */
    public function update($id, $data) {
        try {
            $stmt = $this->db->prepare("
                UPDATE productos 
                SET codigo = ?, 
                    nombre = ?, 
                    descripcion = ?, 
                    precio = ?, 
                    stock = ?, 
                    stock_minimo = ?,
                    fecha_actualizacion = CURRENT_TIMESTAMP
                WHERE id = ?
            ");
            
            $result = $stmt->execute([
                $data['codigo'],
                $data['nombre'],
                $data['descripcion'] ?? '',
                $data['precio'],
                $data['stock'] ?? 0,
                $data['stock_minimo'] ?? 5,
                $id
            ]);

            if ($result) {
                return [
                    'success' => true,
                    'message' => 'Producto actualizado exitosamente'
                ];
            }
            return ['success' => false, 'message' => 'Error al actualizar producto'];
        } catch(PDOException $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Eliminar producto
     */
    public function delete($id) {
        try {
            // Verificar si el producto está en facturas
            $stmt = $this->db->prepare("
                SELECT COUNT(*) as count FROM factura_detalles WHERE producto_id = ?
            ");
            $stmt->execute([$id]);
            $result = $stmt->fetch();

            if ($result['count'] > 0) {
                return [
                    'success' => false, 
                    'message' => 'No se puede eliminar. El producto está en facturas existentes.'
                ];
            }

            $stmt = $this->db->prepare("DELETE FROM productos WHERE id = ?");
            $result = $stmt->execute([$id]);

            if ($result) {
                return [
                    'success' => true,
                    'message' => 'Producto eliminado exitosamente'
                ];
            }
            return ['success' => false, 'message' => 'Error al eliminar producto'];
        } catch(PDOException $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Actualizar stock del producto
     */
    public function updateStock($id, $cantidad) {
        try {
            $stmt = $this->db->prepare("
                UPDATE productos 
                SET stock = stock + ?, 
                    fecha_actualizacion = CURRENT_TIMESTAMP
                WHERE id = ?
            ");
            
            $result = $stmt->execute([$cantidad, $id]);

            if ($result) {
                return [
                    'success' => true,
                    'message' => 'Stock actualizado exitosamente'
                ];
            }
            return ['success' => false, 'message' => 'Error al actualizar stock'];
        } catch(PDOException $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Obtener productos con stock bajo
     */
    public function getStockBajo() {
        try {
            $stmt = $this->db->query("
                SELECT * FROM productos 
                WHERE stock <= stock_minimo
                ORDER BY stock ASC
            ");
            return $stmt->fetchAll();
        } catch(PDOException $e) {
            return ['error' => $e->getMessage()];
        }
    }

    /**
     * Obtener estadísticas de productos
     */
    public function getEstadisticas() {
        try {
            $stmt = $this->db->query("
                SELECT 
                    COUNT(*) as total_productos,
                    SUM(stock) as total_stock,
                    SUM(stock * precio) as valor_inventario,
                    COUNT(CASE WHEN stock <= stock_minimo THEN 1 END) as productos_stock_bajo
                FROM productos
            ");
            return $stmt->fetch();
        } catch(PDOException $e) {
            return ['error' => $e->getMessage()];
        }
    }
}
?>
