<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>
                <i class="bi bi-box"></i> Gestión de Productos
            </h2>
            <a href="index.php?page=productos&action=crear" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Nuevo Producto
            </a>
        </div>
    </div>
</div>

<!-- Buscador -->
<div class="row mb-3">
    <div class="col-md-6">
        <div class="input-group">
            <span class="input-group-text">
                <i class="bi bi-search"></i>
            </span>
            <input type="text" class="form-control" id="buscarProducto" placeholder="Buscar por código, nombre o descripción...">
        </div>
    </div>
    <div class="col-md-6 text-end">
        <span class="badge bg-info fs-6">
            Total: <?php echo count($productos); ?> productos
        </span>
    </div>
</div>

<!-- Tabla de Productos -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="tablaProductos">
                        <thead class="table-light">
                            <tr>
                                <th>Código</th>
                                <th>Nombre</th>
                                <th>Descripción</th>
                                <th>Precio</th>
                                <th>Stock</th>
                                <th>Stock Mínimo</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($productos)): ?>
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                                    <p class="text-muted mt-2">No hay productos registrados</p>
                                    <a href="index.php?page=productos&action=crear" class="btn btn-primary btn-sm">
                                        <i class="bi bi-plus"></i> Agregar Primer Producto
                                    </a>
                                </td>
                            </tr>
                            <?php else: ?>
                                <?php foreach ($productos as $producto): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($producto['codigo']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($producto['nombre']); ?></td>
                                    <td>
                                        <small class="text-muted">
                                            <?php 
                                            $desc = htmlspecialchars($producto['descripcion']);
                                            echo strlen($desc) > 50 ? substr($desc, 0, 50) . '...' : $desc;
                                            ?>
                                        </small>
                                    </td>
                                    <td><strong>$<?php echo number_format($producto['precio'], 2); ?></strong></td>
                                    <td>
                                        <?php if ($producto['stock'] <= 0): ?>
                                            <span class="badge bg-danger"><?php echo $producto['stock']; ?></span>
                                        <?php elseif ($producto['stock'] <= $producto['stock_minimo']): ?>
                                            <span class="badge bg-warning"><?php echo $producto['stock']; ?></span>
                                        <?php else: ?>
                                            <span class="badge bg-success"><?php echo $producto['stock']; ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo $producto['stock_minimo']; ?></td>
                                    <td>
                                        <?php if ($producto['stock'] <= 0): ?>
                                            <span class="badge bg-danger">Sin Stock</span>
                                        <?php elseif ($producto['stock'] <= $producto['stock_minimo']): ?>
                                            <span class="badge bg-warning">Stock Bajo</span>
                                        <?php else: ?>
                                            <span class="badge bg-success">Disponible</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="index.php?page=productos&action=editar&id=<?php echo $producto['id']; ?>" 
                                               class="btn btn-outline-primary" 
                                               title="Editar">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="index.php?page=productos&action=eliminar&id=<?php echo $producto['id']; ?>" 
                                               class="btn btn-outline-danger" 
                                               title="Eliminar"
                                               onclick="return confirm('¿Está seguro de eliminar este producto?');">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Búsqueda en tiempo real
document.getElementById('buscarProducto').addEventListener('keyup', function() {
    const searchTerm = this.value.toLowerCase();
    const rows = document.querySelectorAll('#tablaProductos tbody tr');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(searchTerm) ? '' : 'none';
    });
});
</script>
