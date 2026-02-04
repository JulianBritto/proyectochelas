<?php
require_once __DIR__ . '/../models/Producto.php';

class ProductoController {
    private $model;

    public function __construct() {
        $this->model = new Producto();
    }

    /**
     * Listar todos los productos
     */
    public function index() {
        $productos = $this->model->getAll();
        include __DIR__ . '/../views/productos/index.php';
    }

    /**
     * Mostrar formulario de creación
     */
    public function crear() {
        include __DIR__ . '/../views/productos/crear.php';
    }

    /**
     * Guardar nuevo producto
     */
    public function guardar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'codigo' => $_POST['codigo'] ?? '',
                'nombre' => $_POST['nombre'] ?? '',
                'descripcion' => $_POST['descripcion'] ?? '',
                'precio' => $_POST['precio'] ?? 0,
                'stock' => $_POST['stock'] ?? 0,
                'stock_minimo' => $_POST['stock_minimo'] ?? 5
            ];

            // Validaciones
            $errores = $this->validar($data);
            
            if (empty($errores)) {
                $result = $this->model->create($data);
                
                if ($result['success']) {
                    header('Location: index.php?page=productos&mensaje=Producto creado exitosamente');
                    exit;
                } else {
                    $error = $result['error'] ?? $result['message'];
                    include __DIR__ . '/../views/productos/crear.php';
                }
            } else {
                include __DIR__ . '/../views/productos/crear.php';
            }
        }
    }

    /**
     * Mostrar formulario de edición
     */
    public function editar() {
        $id = $_GET['id'] ?? 0;
        $producto = $this->model->getById($id);
        
        if (!$producto) {
            header('Location: index.php?page=productos&error=Producto no encontrado');
            exit;
        }
        
        include __DIR__ . '/../views/productos/editar.php';
    }

    /**
     * Actualizar producto
     */
    public function actualizar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? 0;
            
            $data = [
                'codigo' => $_POST['codigo'] ?? '',
                'nombre' => $_POST['nombre'] ?? '',
                'descripcion' => $_POST['descripcion'] ?? '',
                'precio' => $_POST['precio'] ?? 0,
                'stock' => $_POST['stock'] ?? 0,
                'stock_minimo' => $_POST['stock_minimo'] ?? 5
            ];

            // Validaciones
            $errores = $this->validar($data, $id);
            
            if (empty($errores)) {
                $result = $this->model->update($id, $data);
                
                if ($result['success']) {
                    header('Location: index.php?page=productos&mensaje=Producto actualizado exitosamente');
                    exit;
                } else {
                    $error = $result['error'] ?? $result['message'];
                    $producto = $this->model->getById($id);
                    include __DIR__ . '/../views/productos/editar.php';
                }
            } else {
                $producto = $this->model->getById($id);
                include __DIR__ . '/../views/productos/editar.php';
            }
        }
    }

    /**
     * Eliminar producto
     */
    public function eliminar() {
        $id = $_GET['id'] ?? 0;
        $result = $this->model->delete($id);
        
        if ($result['success']) {
            header('Location: index.php?page=productos&mensaje=' . urlencode($result['message']));
        } else {
            header('Location: index.php?page=productos&error=' . urlencode($result['message']));
        }
        exit;
    }

    /**
     * Buscar productos (AJAX)
     */
    public function buscar() {
        header('Content-Type: application/json');
        $termino = $_GET['q'] ?? '';
        
        if (empty($termino)) {
            echo json_encode([]);
            exit;
        }
        
        $productos = $this->model->search($termino);
        echo json_encode($productos);
        exit;
    }

    /**
     * Obtener producto por ID (AJAX)
     */
    public function obtener() {
        header('Content-Type: application/json');
        $id = $_GET['id'] ?? 0;
        $producto = $this->model->getById($id);
        echo json_encode($producto);
        exit;
    }

    /**
     * Validar datos del producto
     */
    private function validar($data, $id = null) {
        $errores = [];

        if (empty($data['codigo'])) {
            $errores['codigo'] = 'El código es obligatorio';
        } else {
            // Verificar código único
            $productoExistente = $this->model->getByCodigo($data['codigo']);
            if ($productoExistente && (!$id || $productoExistente['id'] != $id)) {
                $errores['codigo'] = 'El código ya existe';
            }
        }

        if (empty($data['nombre'])) {
            $errores['nombre'] = 'El nombre es obligatorio';
        }

        if (!is_numeric($data['precio']) || $data['precio'] < 0) {
            $errores['precio'] = 'El precio debe ser un número válido';
        }

        if (!is_numeric($data['stock']) || $data['stock'] < 0) {
            $errores['stock'] = 'El stock debe ser un número válido';
        }

        if (!is_numeric($data['stock_minimo']) || $data['stock_minimo'] < 0) {
            $errores['stock_minimo'] = 'El stock mínimo debe ser un número válido';
        }

        return $errores;
    }
}
?>
