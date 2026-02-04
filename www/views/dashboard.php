<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="bi bi-speedometer2"></i> Dashboard
        </h2>
    </div>
</div>

<!-- Tarjetas de Estadísticas -->
<div class="row mb-4">
    <!-- Total Productos -->
    <div class="col-md-3 mb-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-0">Total Productos</h6>
                        <h2 class="mb-0"><?php echo $statsProductos['total_productos'] ?? 0; ?></h2>
                    </div>
                    <div>
                        <i class="bi bi-box-seam" style="font-size: 3rem; opacity: 0.5;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stock Total -->
    <div class="col-md-3 mb-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-0">Stock Total</h6>
                        <h2 class="mb-0"><?php echo number_format($statsProductos['total_stock'] ?? 0); ?></h2>
                    </div>
                    <div>
                        <i class="bi bi-boxes" style="font-size: 3rem; opacity: 0.5;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Valor Inventario -->
    <div class="col-md-3 mb-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-0">Valor Inventario</h6>
                        <h2 class="mb-0">$<?php echo number_format($statsProductos['valor_inventario'] ?? 0, 2); ?></h2>
                    </div>
                    <div>
                        <i class="bi bi-cash-stack" style="font-size: 3rem; opacity: 0.5;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Ventas -->
    <div class="col-md-3 mb-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-0">Total Ventas</h6>
                        <h2 class="mb-0">$<?php echo number_format($statsFacturas['total_ventas'] ?? 0, 2); ?></h2>
                    </div>
                    <div>
                        <i class="bi bi-graph-up-arrow" style="font-size: 3rem; opacity: 0.5;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Segunda fila de estadísticas -->
<div class="row mb-4">
    <!-- Total Facturas -->
    <div class="col-md-4 mb-3">
        <div class="card">
            <div class="card-body">
                <h6 class="card-title text-muted">Total Facturas</h6>
                <h3><?php echo $statsFacturas['total_facturas'] ?? 0; ?></h3>
                <small class="text-muted">
                    <i class="bi bi-receipt"></i> Facturas generadas
                </small>
            </div>
        </div>
    </div>

    <!-- Promedio de Venta -->
    <div class="col-md-4 mb-3">
        <div class="card">
            <div class="card-body">
                <h6 class="card-title text-muted">Promedio por Venta</h6>
                <h3>$<?php echo number_format($statsFacturas['promedio_venta'] ?? 0, 2); ?></h3>
                <small class="text-muted">
                    <i class="bi bi-calculator"></i> Ticket promedio
                </small>
            </div>
        </div>
    </div>

    <!-- Stock Bajo -->
    <div class="col-md-4 mb-3">
        <div class="card border-danger">
            <div class="card-body">
                <h6 class="card-title text-danger">Productos Stock Bajo</h6>
                <h3 class="text-danger"><?php echo $statsProductos['productos_stock_bajo'] ?? 0; ?></h3>
                <small class="text-muted">
                    <i class="bi bi-exclamation-triangle"></i> Requieren atención
                </small>
            </div>
        </div>
    </div>
</div>

<!-- Alertas de Stock Bajo -->
<?php if (!empty($productosStockBajo)): ?>
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-warning">
            <div class="card-header bg-warning text-white">
                <h5 class="mb-0">
                    <i class="bi bi-exclamation-triangle-fill"></i> Productos con Stock Bajo
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm table-hover">
                        <thead>
                            <tr>
                                <th>Código</th>
                                <th>Producto</th>
                                <th>Stock Actual</th>
                                <th>Stock Mínimo</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($productosStockBajo as $producto): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($producto['codigo']); ?></strong></td>
                                <td><?php echo htmlspecialchars($producto['nombre']); ?></td>
                                <td>
                                    <span class="badge bg-danger"><?php echo $producto['stock']; ?></span>
                                </td>
                                <td><?php echo $producto['stock_minimo']; ?></td>
                                <td>
                                    <?php if ($producto['stock'] == 0): ?>
                                        <span class="badge bg-danger">Sin Stock</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning">Stock Bajo</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Accesos Rápidos -->
<div class="row">
    <div class="col-12">
        <h4 class="mb-3">Accesos Rápidos</h4>
    </div>
    
    <div class="col-md-4 mb-3">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="bi bi-plus-circle text-primary" style="font-size: 3rem;"></i>
                <h5 class="card-title mt-3">Nuevo Producto</h5>
                <p class="card-text">Agregar un nuevo producto al inventario</p>
                <a href="index.php?page=productos&action=crear" class="btn btn-primary">
                    <i class="bi bi-plus"></i> Agregar Producto
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="bi bi-receipt-cutoff text-success" style="font-size: 3rem;"></i>
                <h5 class="card-title mt-3">Nueva Factura</h5>
                <p class="card-text">Generar una nueva factura de venta</p>
                <a href="index.php?page=factura_crear" class="btn btn-success">
                    <i class="bi bi-plus"></i> Crear Factura
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="bi bi-list-ul text-info" style="font-size: 3rem;"></i>
                <h5 class="card-title mt-3">Ver Productos</h5>
                <p class="card-text">Consultar y gestionar el inventario</p>
                <a href="index.php?page=productos" class="btn btn-info text-white">
                    <i class="bi bi-eye"></i> Ver Inventario
                </a>
            </div>
        </div>
    </div>
</div>
