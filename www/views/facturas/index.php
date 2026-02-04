<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>
                <i class="bi bi-receipt"></i> Gestión de Facturas
            </h2>
            <a href="index.php?page=factura_crear" class="btn btn-success">
                <i class="bi bi-plus-circle"></i> Nueva Factura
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
            <input type="text" class="form-control" id="buscarFactura" placeholder="Buscar por número, cliente o documento...">
        </div>
    </div>
    <div class="col-md-6 text-end">
        <span class="badge bg-success fs-6">
            Total: <?php echo count($facturas); ?> facturas
        </span>
    </div>
</div>

<!-- Tabla de Facturas -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="tablaFacturas">
                        <thead class="table-light">
                            <tr>
                                <th>N° Factura</th>
                                <th>Cliente</th>
                                <th>Documento</th>
                                <th>Fecha</th>
                                <th>Subtotal</th>
                                <th>Impuesto</th>
                                <th>Total</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($facturas)): ?>
                            <tr>
                                <td colspan="9" class="text-center py-4">
                                    <i class="bi bi-receipt" style="font-size: 3rem; color: #ccc;"></i>
                                    <p class="text-muted mt-2">No hay facturas registradas</p>
                                    <a href="index.php?page=factura_crear" class="btn btn-success btn-sm">
                                        <i class="bi bi-plus"></i> Crear Primera Factura
                                    </a>
                                </td>
                            </tr>
                            <?php else: ?>
                                <?php foreach ($facturas as $factura): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($factura['numero_factura']); ?></strong>
                                    </td>
                                    <td><?php echo htmlspecialchars($factura['cliente_nombre']); ?></td>
                                    <td>
                                        <small class="text-muted">
                                            <?php echo htmlspecialchars($factura['cliente_documento'] ?: 'N/A'); ?>
                                        </small>
                                    </td>
                                    <td>
                                        <small>
                                            <?php echo date('d/m/Y', strtotime($factura['fecha'])); ?><br>
                                            <span class="text-muted"><?php echo date('H:i', strtotime($factura['fecha'])); ?></span>
                                        </small>
                                    </td>
                                    <td>$<?php echo number_format($factura['subtotal'], 2); ?></td>
                                    <td>$<?php echo number_format($factura['impuesto'], 2); ?></td>
                                    <td><strong>$<?php echo number_format($factura['total'], 2); ?></strong></td>
                                    <td>
                                        <?php if ($factura['estado'] === 'PAGADA'): ?>
                                            <span class="badge bg-success">Pagada</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Anulada</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="index.php?page=factura_ver&id=<?php echo $factura['id']; ?>" 
                                               class="btn btn-outline-info" 
                                               title="Ver Detalle">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="index.php?page=factura_imprimir&id=<?php echo $factura['id']; ?>" 
                                               class="btn btn-outline-secondary" 
                                               title="Imprimir"
                                               target="_blank">
                                                <i class="bi bi-printer"></i>
                                            </a>
                                            <?php if ($factura['estado'] === 'PAGADA'): ?>
                                            <a href="index.php?page=factura_anular&id=<?php echo $factura['id']; ?>" 
                                               class="btn btn-outline-danger" 
                                               title="Anular"
                                               onclick="return confirm('¿Está seguro de anular esta factura? Se devolverá el stock de los productos.');">
                                                <i class="bi bi-x-circle"></i>
                                            </a>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                        <?php if (!empty($facturas)): ?>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="6" class="text-end">Total General:</th>
                                <th>
                                    $<?php 
                                    $totalGeneral = array_sum(array_column(array_filter($facturas, function($f) {
                                        return $f['estado'] === 'PAGADA';
                                    }), 'total'));
                                    echo number_format($totalGeneral, 2);
                                    ?>
                                </th>
                                <th colspan="2"></th>
                            </tr>
                        </tfoot>
                        <?php endif; ?>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Búsqueda en tiempo real
document.getElementById('buscarFactura').addEventListener('keyup', function() {
    const searchTerm = this.value.toLowerCase();
    const rows = document.querySelectorAll('#tablaFacturas tbody tr');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(searchTerm) ? '' : 'none';
    });
});
</script>
