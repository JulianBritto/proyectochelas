<?php
// Iniciar sesión
session_start();

// Configuración de errores (desactivar en producción)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Incluir configuración de base de datos
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Producto.php';
require_once __DIR__ . '/models/Factura.php';

// Obtener la página solicitada
$page = $_GET['page'] ?? 'dashboard';
$action = $_GET['action'] ?? 'index';

// Título de la página
$pageTitle = 'Sistema de Inventario';

// Obtener estadísticas para el dashboard
$productoModel = new Producto();
$facturaModel = new Factura();
$statsProductos = $productoModel->getEstadisticas();
$statsFacturas = $facturaModel->getEstadisticas();
$productosStockBajo = $productoModel->getStockBajo();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-box-seam"></i> Sistema de Inventario
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php echo $page === 'dashboard' ? 'active' : ''; ?>" href="index.php">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $page === 'productos' ? 'active' : ''; ?>" href="index.php?page=productos">
                            <i class="bi bi-box"></i> Productos
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $page === 'facturas' || $page === 'factura_crear' || $page === 'factura_ver' ? 'active' : ''; ?>" href="index.php?page=facturas">
                            <i class="bi bi-receipt"></i> Facturas
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Contenido Principal -->
    <div class="container-fluid mt-4">
        <?php
        // Mostrar mensajes de éxito o error
        if (isset($_GET['mensaje'])) {
            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle"></i> ' . htmlspecialchars($_GET['mensaje']) . '
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                  </div>';
        }
        
        if (isset($_GET['error'])) {
            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle"></i> ' . htmlspecialchars($_GET['error']) . '
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                  </div>';
        }

        // Enrutamiento simple
        switch ($page) {
            case 'productos':
                require_once __DIR__ . '/controllers/ProductoController.php';
                $controller = new ProductoController();
                
                switch ($action) {
                    case 'crear':
                        $controller->crear();
                        break;
                    case 'guardar':
                        $controller->guardar();
                        break;
                    case 'editar':
                        $controller->editar();
                        break;
                    case 'actualizar':
                        $controller->actualizar();
                        break;
                    case 'eliminar':
                        $controller->eliminar();
                        break;
                    case 'buscar':
                        $controller->buscar();
                        break;
                    case 'obtener':
                        $controller->obtener();
                        break;
                    default:
                        $controller->index();
                }
                break;

            case 'facturas':
                require_once __DIR__ . '/controllers/FacturaController.php';
                $controller = new FacturaController();
                $controller->index();
                break;

            case 'factura_crear':
                require_once __DIR__ . '/controllers/FacturaController.php';
                $controller = new FacturaController();
                
                if ($action === 'guardar') {
                    $controller->guardar();
                } else {
                    $controller->crear();
                }
                break;

            case 'factura_ver':
                require_once __DIR__ . '/controllers/FacturaController.php';
                $controller = new FacturaController();
                $controller->ver();
                break;

            case 'factura_anular':
                require_once __DIR__ . '/controllers/FacturaController.php';
                $controller = new FacturaController();
                $controller->anular();
                break;

            case 'factura_imprimir':
                require_once __DIR__ . '/controllers/FacturaController.php';
                $controller = new FacturaController();
                $controller->imprimir();
                break;

            case 'dashboard':
            default:
                // Dashboard
                include __DIR__ . '/views/dashboard.php';
                break;
        }
        ?>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script src="assets/js/main.js"></script>
</body>
</html>
