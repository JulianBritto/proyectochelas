<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>
                <i class="bi bi-plus-circle"></i> Nueva Factura
            </h2>
            <a href="index.php?page=facturas" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>
    </div>
</div>

<?php if (isset($error)): ?>
<div class="alert alert-danger alert-dismissible fade show">
    <i class="bi bi-exclamation-triangle"></i> <?php echo htmlspecialchars($error); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<form method="POST" action="index.php?page=factura_crear&action=guardar" id="formFactura">
    <div class="row">
        <!-- Información del Cliente -->
        <div class="col-lg-4 mb-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-person"></i> Datos del Cliente</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="cliente_nombre" class="form-label">Nombre del Cliente</label>
                        <input type="text" class="form-control" id="cliente_nombre" name="cliente_nombre" value="Cliente General">
                    </div>
                    <div class="mb-3">
                        <label for="cliente_documento" class="form-label">Documento</label>
                        <input type="text" class="form-control" id="cliente_documento" name="cliente_documento" placeholder="DNI/RUC">
                    </div>
                    <div class="mb-3">
                        <label for="impuesto_porcentaje" class="form-label">Impuesto (%)</label>
                        <input type="number" class="form-control" id="impuesto_porcentaje" name="impuesto_porcentaje" value="18" min="0" max="100" step="0.01">
                        <small class="text-muted">IGV u otro impuesto aplicable</small>
                    </div>
                </div>
            </div>

            <!-- Resumen -->
            <div class="card mt-3">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="bi bi-calculator"></i> Resumen</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal:</span>
                        <strong id="resumen_subtotal">$0.00</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Impuesto:</span>
                        <strong id="resumen_impuesto">$0.00</strong>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <strong>Total:</strong>
                        <strong class="text-success fs-4" id="resumen_total">$0.00</strong>
                    </div>
                </div>
            </div>
        </div>

        <!-- Productos -->
        <div class="col-lg-8 mb-4">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="bi bi-cart"></i> Productos</h5>
                </div>
                <div class="card-body">
                    <!-- Selector de Productos -->
                    <div class="row mb-3">
                        <div class="col-md-8">
                            <label for="producto_select" class="form-label">Seleccionar Producto</label>
                            <select class="form-select" id="producto_select">
                                <option value="">-- Seleccione un producto --</option>
                                <?php foreach ($productos as $prod): ?>
                                    <?php if ($prod['stock'] > 0): ?>
                                    <option value="<?php echo $prod['id']; ?>" 
                                            data-nombre="<?php echo htmlspecialchars($prod['nombre']); ?>"
                                            data-precio="<?php echo $prod['precio']; ?>"
                                            data-stock="<?php echo $prod['stock']; ?>">
                                        <?php echo htmlspecialchars($prod['codigo'] . ' - ' . $prod['nombre']); ?> 
                                        (Stock: <?php echo $prod['stock']; ?>) - $<?php echo number_format($prod['precio'], 2); ?>
                                    </option>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="cantidad_input" class="form-label">Cantidad</label>
                            <input type="number" class="form-control" id="cantidad_input" min="1" value="1">
                        </div>
                        <div class="col-md-1">
                            <label class="form-label">&nbsp;</label>
                            <button type="button" class="btn btn-primary w-100" id="btnAgregarProducto">
                                <i class="bi bi-plus"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Tabla de Productos Agregados -->
                    <div class="table-responsive">
                        <table class="table table-sm table-hover" id="tablaProductosFactura">
                            <thead class="table-light">
                                <tr>
                                    <th>Producto</th>
                                    <th>Precio Unit.</th>
                                    <th>Cantidad</th>
                                    <th>Subtotal</th>
                                    <th>Acción</th>
                                </tr>
                            </thead>
                            <tbody id="productosFacturaBody">
                                <tr id="emptyRow">
                                    <td colspan="5" class="text-center text-muted">
                                        <i class="bi bi-cart-x"></i> No hay productos agregados
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Campo oculto para enviar productos -->
    <input type="hidden" name="productos_json" id="productos_json">

    <!-- Botones de Acción -->
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between">
                <a href="index.php?page=facturas" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Cancelar
                </a>
                <button type="submit" class="btn btn-success btn-lg" id="btnGuardarFactura">
                    <i class="bi bi-save"></i> Generar Factura
                </button>
            </div>
        </div>
    </div>
</form>

<script>
// Array para almacenar productos de la factura
let productosFactura = [];

// Agregar producto a la factura
document.getElementById('btnAgregarProducto').addEventListener('click', function() {
    const select = document.getElementById('producto_select');
    const cantidad = parseInt(document.getElementById('cantidad_input').value);
    
    if (!select.value) {
        alert('Por favor seleccione un producto');
        return;
    }
    
    if (cantidad <= 0) {
        alert('La cantidad debe ser mayor a 0');
        return;
    }
    
    const option = select.options[select.selectedIndex];
    const productoId = parseInt(select.value);
    const nombre = option.dataset.nombre;
    const precio = parseFloat(option.dataset.precio);
    const stock = parseInt(option.dataset.stock);
    
    if (cantidad > stock) {
        alert(`Stock insuficiente. Disponible: ${stock}`);
        return;
    }
    
    // Verificar si el producto ya está en la lista
    const existente = productosFactura.find(p => p.producto_id === productoId);
    if (existente) {
        if (existente.cantidad + cantidad > stock) {
            alert(`Stock insuficiente. Disponible: ${stock}, Ya agregado: ${existente.cantidad}`);
            return;
        }
        existente.cantidad += cantidad;
    } else {
        productosFactura.push({
            producto_id: productoId,
            nombre: nombre,
            precio_unitario: precio,
            cantidad: cantidad
        });
    }
    
    actualizarTablaProductos();
    calcularTotales();
    
    // Resetear selector
    select.value = '';
    document.getElementById('cantidad_input').value = 1;
});

// Actualizar tabla de productos
function actualizarTablaProductos() {
    const tbody = document.getElementById('productosFacturaBody');
    const emptyRow = document.getElementById('emptyRow');
    
    if (productosFactura.length === 0) {
        emptyRow.style.display = '';
        return;
    }
    
    emptyRow.style.display = 'none';
    
    let html = '';
    productosFactura.forEach((producto, index) => {
        const subtotal = producto.cantidad * producto.precio_unitario;
        html += `
            <tr>
                <td>${producto.nombre}</td>
                <td>$${producto.precio_unitario.toFixed(2)}</td>
                <td>
                    <input type="number" class="form-control form-control-sm" 
                           value="${producto.cantidad}" 
                           min="1" 
                           onchange="actualizarCantidad(${index}, this.value)"
                           style="width: 80px;">
                </td>
                <td><strong>$${subtotal.toFixed(2)}</strong></td>
                <td>
                    <button type="button" class="btn btn-sm btn-danger" onclick="eliminarProducto(${index})">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    });
    
    tbody.innerHTML = html + emptyRow.outerHTML;
}

// Actualizar cantidad de producto
function actualizarCantidad(index, nuevaCantidad) {
    nuevaCantidad = parseInt(nuevaCantidad);
    if (nuevaCantidad > 0) {
        productosFactura[index].cantidad = nuevaCantidad;
        actualizarTablaProductos();
        calcularTotales();
    }
}

// Eliminar producto
function eliminarProducto(index) {
    productosFactura.splice(index, 1);
    actualizarTablaProductos();
    calcularTotales();
}

// Calcular totales
function calcularTotales() {
    const impuestoPorcentaje = parseFloat(document.getElementById('impuesto_porcentaje').value) / 100;
    
    let subtotal = 0;
    productosFactura.forEach(producto => {
        subtotal += producto.cantidad * producto.precio_unitario;
    });
    
    const impuesto = subtotal * impuestoPorcentaje;
    const total = subtotal + impuesto;
    
    document.getElementById('resumen_subtotal').textContent = '$' + subtotal.toFixed(2);
    document.getElementById('resumen_impuesto').textContent = '$' + impuesto.toFixed(2);
    document.getElementById('resumen_total').textContent = '$' + total.toFixed(2);
}

// Recalcular al cambiar impuesto
document.getElementById('impuesto_porcentaje').addEventListener('input', calcularTotales);

// Enviar formulario
document.getElementById('formFactura').addEventListener('submit', function(e) {
    if (productosFactura.length === 0) {
        e.preventDefault();
        alert('Debe agregar al menos un producto a la factura');
        return false;
    }
    
    // Convertir productos a JSON
    document.getElementById('productos_json').value = JSON.stringify(productosFactura);
});
</script>
