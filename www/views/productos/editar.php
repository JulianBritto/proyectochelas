<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>
                <i class="bi bi-pencil"></i> Editar Producto
            </h2>
            <a href="index.php?page=productos" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-body">
                <?php if (isset($error)): ?>
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle"></i> <?php echo htmlspecialchars($error); ?>
                </div>
                <?php endif; ?>

                <form method="POST" action="index.php?page=productos&action=actualizar" id="formProducto">
                    <input type="hidden" name="id" value="<?php echo $producto['id']; ?>">
                    
                    <div class="row">
                        <!-- Código -->
                        <div class="col-md-6 mb-3">
                            <label for="codigo" class="form-label">
                                Código <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control <?php echo isset($errores['codigo']) ? 'is-invalid' : ''; ?>" 
                                   id="codigo" 
                                   name="codigo" 
                                   value="<?php echo htmlspecialchars($producto['codigo']); ?>"
                                   required>
                            <?php if (isset($errores['codigo'])): ?>
                            <div class="invalid-feedback">
                                <?php echo $errores['codigo']; ?>
                            </div>
                            <?php endif; ?>
                            <small class="text-muted">Código único del producto</small>
                        </div>

                        <!-- Nombre -->
                        <div class="col-md-6 mb-3">
                            <label for="nombre" class="form-label">
                                Nombre <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control <?php echo isset($errores['nombre']) ? 'is-invalid' : ''; ?>" 
                                   id="nombre" 
                                   name="nombre" 
                                   value="<?php echo htmlspecialchars($producto['nombre']); ?>"
                                   required>
                            <?php if (isset($errores['nombre'])): ?>
                            <div class="invalid-feedback">
                                <?php echo $errores['nombre']; ?>
                            </div>
                            <?php endif; ?>
                        </div>

                        <!-- Descripción -->
                        <div class="col-12 mb-3">
                            <label for="descripcion" class="form-label">Descripción</label>
                            <textarea class="form-control" 
                                      id="descripcion" 
                                      name="descripcion" 
                                      rows="3"><?php echo htmlspecialchars($producto['descripcion']); ?></textarea>
                            <small class="text-muted">Descripción detallada del producto</small>
                        </div>

                        <!-- Precio -->
                        <div class="col-md-4 mb-3">
                            <label for="precio" class="form-label">
                                Precio <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" 
                                       class="form-control <?php echo isset($errores['precio']) ? 'is-invalid' : ''; ?>" 
                                       id="precio" 
                                       name="precio" 
                                       step="0.01" 
                                       min="0"
                                       value="<?php echo htmlspecialchars($producto['precio']); ?>"
                                       required>
                                <?php if (isset($errores['precio'])): ?>
                                <div class="invalid-feedback">
                                    <?php echo $errores['precio']; ?>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Stock -->
                        <div class="col-md-4 mb-3">
                            <label for="stock" class="form-label">
                                Stock Actual <span class="text-danger">*</span>
                            </label>
                            <input type="number" 
                                   class="form-control <?php echo isset($errores['stock']) ? 'is-invalid' : ''; ?>" 
                                   id="stock" 
                                   name="stock" 
                                   min="0"
                                   value="<?php echo htmlspecialchars($producto['stock']); ?>"
                                   required>
                            <?php if (isset($errores['stock'])): ?>
                            <div class="invalid-feedback">
                                <?php echo $errores['stock']; ?>
                            </div>
                            <?php endif; ?>
                        </div>

                        <!-- Stock Mínimo -->
                        <div class="col-md-4 mb-3">
                            <label for="stock_minimo" class="form-label">
                                Stock Mínimo <span class="text-danger">*</span>
                            </label>
                            <input type="number" 
                                   class="form-control <?php echo isset($errores['stock_minimo']) ? 'is-invalid' : ''; ?>" 
                                   id="stock_minimo" 
                                   name="stock_minimo" 
                                   min="0"
                                   value="<?php echo htmlspecialchars($producto['stock_minimo']); ?>"
                                   required>
                            <?php if (isset($errores['stock_minimo'])): ?>
                            <div class="invalid-feedback">
                                <?php echo $errores['stock_minimo']; ?>
                            </div>
                            <?php endif; ?>
                            <small class="text-muted">Alerta cuando el stock llegue a este nivel</small>
                        </div>
                    </div>

                    <!-- Información adicional -->
                    <div class="alert alert-info">
                        <small>
                            <strong>Fecha de creación:</strong> <?php echo date('d/m/Y H:i', strtotime($producto['fecha_creacion'])); ?><br>
                            <strong>Última actualización:</strong> <?php echo date('d/m/Y H:i', strtotime($producto['fecha_actualizacion'])); ?>
                        </small>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between">
                        <a href="index.php?page=productos" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Actualizar Producto
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Validación del formulario
document.getElementById('formProducto').addEventListener('submit', function(e) {
    const codigo = document.getElementById('codigo').value.trim();
    const nombre = document.getElementById('nombre').value.trim();
    const precio = parseFloat(document.getElementById('precio').value);
    const stock = parseInt(document.getElementById('stock').value);
    const stockMinimo = parseInt(document.getElementById('stock_minimo').value);

    if (!codigo || !nombre) {
        e.preventDefault();
        alert('Por favor complete todos los campos obligatorios');
        return false;
    }

    if (precio < 0 || stock < 0 || stockMinimo < 0) {
        e.preventDefault();
        alert('Los valores numéricos no pueden ser negativos');
        return false;
    }
});
</script>
