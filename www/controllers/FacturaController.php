<?php
require_once __DIR__ . '/../models/Factura.php';
require_once __DIR__ . '/../models/Producto.php';

class FacturaController {
    private $model;
    private $productoModel;

    public function __construct() {
        $this->model = new Factura();
        $this->productoModel = new Producto();
    }

    /**
     * Listar todas las facturas
     */
    public function index() {
        $facturas = $this->model->getAll();
        include __DIR__ . '/../views/facturas/index.php';
    }

    /**
     * Mostrar formulario de creación
     */
    public function crear() {
        $productos = $this->productoModel->getAll();
        include __DIR__ . '/../views/facturas/crear.php';
    }

    /**
     * Guardar nueva factura
     */
    public function guardar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Decodificar productos del JSON
            $productosJson = $_POST['productos_json'] ?? '[]';
            $productos = json_decode($productosJson, true);

            if (empty($productos)) {
                $error = 'Debe agregar al menos un producto a la factura';
                $productosDisponibles = $this->productoModel->getAll();
                include __DIR__ . '/../views/facturas/crear.php';
                return;
            }

            $data = [
                'cliente_nombre' => $_POST['cliente_nombre'] ?? 'Cliente General',
                'cliente_documento' => $_POST['cliente_documento'] ?? '',
                'impuesto_porcentaje' => floatval($_POST['impuesto_porcentaje'] ?? 0.18),
                'productos' => $productos,
                'estado' => 'PAGADA'
            ];

            // Validar stock disponible
            $errores = $this->validarStock($productos);
            
            if (empty($errores)) {
                $result = $this->model->create($data);
                
                if ($result['success']) {
                    header('Location: index.php?page=factura_ver&id=' . $result['id'] . '&mensaje=Factura creada exitosamente');
                    exit;
                } else {
                    $error = $result['error'] ?? $result['message'];
                    $productosDisponibles = $this->productoModel->getAll();
                    include __DIR__ . '/../views/facturas/crear.php';
                }
            } else {
                $error = implode(', ', $errores);
                $productosDisponibles = $this->productoModel->getAll();
                include __DIR__ . '/../views/facturas/crear.php';
            }
        }
    }

    /**
     * Ver detalle de factura
     */
    public function ver() {
        $id = $_GET['id'] ?? 0;
        $factura = $this->model->getById($id);
        
        if (!$factura) {
            header('Location: index.php?page=facturas&error=Factura no encontrada');
            exit;
        }
        
        include __DIR__ . '/../views/facturas/ver.php';
    }

    /**
     * Anular factura
     */
    public function anular() {
        $id = $_GET['id'] ?? 0;
        $result = $this->model->anular($id);
        
        if ($result['success']) {
            header('Location: index.php?page=facturas&mensaje=' . urlencode($result['message']));
        } else {
            header('Location: index.php?page=facturas&error=' . urlencode($result['message']));
        }
        exit;
    }

    /**
     * Imprimir factura
     */
    public function imprimir() {
        $id = $_GET['id'] ?? 0;
        $factura = $this->model->getById($id);
        
        if (!$factura) {
            header('Location: index.php?page=facturas&error=Factura no encontrada');
            exit;
        }
        
        include __DIR__ . '/../views/facturas/imprimir.php';
    }

    /**
     * Buscar facturas (AJAX)
     */
    public function buscar() {
        header('Content-Type: application/json');
        $termino = $_GET['q'] ?? '';
        
        if (empty($termino)) {
            echo json_encode([]);
            exit;
        }
        
        $facturas = $this->model->search($termino);
        echo json_encode($facturas);
        exit;
    }

    /**
     * Validar stock disponible
     */
    private function validarStock($productos) {
        $errores = [];

        foreach ($productos as $item) {
            $producto = $this->productoModel->getById($item['producto_id']);
            
            if (!$producto) {
                $errores[] = "Producto con ID {$item['producto_id']} no encontrado";
                continue;
            }

            if ($producto['stock'] < $item['cantidad']) {
                $errores[] = "Stock insuficiente para {$producto['nombre']}. Disponible: {$producto['stock']}, Solicitado: {$item['cantidad']}";
            }
        }

        return $errores;
    }

    /**
     * Obtener estadísticas (AJAX)
     */
    public function estadisticas() {
        header('Content-Type: application/json');
        
        $fechaInicio = $_GET['fecha_inicio'] ?? null;
        $fechaFin = $_GET['fecha_fin'] ?? null;
        
        $stats = $this->model->getEstadisticas($fechaInicio, $fechaFin);
        echo json_encode($stats);
        exit;
    }

    /**
     * Obtener productos más vendidos (AJAX)
     */
    public function productosMasVendidos() {
        header('Content-Type: application/json');
        
        $limite = $_GET['limite'] ?? 10;
        $productos = $this->model->getProductosMasVendidos($limite);
        echo json_encode($productos);
        exit;
    }
}
?>
