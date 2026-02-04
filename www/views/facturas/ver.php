<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>
                <i class="bi bi-receipt"></i> Detalle de Factura
            </h2>
            <div>
                <a href="index.php?page=factura_imprimir&id=<?php echo $factura['id']; ?>" 
                   class="btn btn-secondary" 
                   target="_blank">
                    <i class="bi bi-printer"></i> Imprimir
                </a>
                <a href="index.php?page=facturas" class="btn btn-primary">
                    <i class="bi bi-arrow-left"></i> Volver
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Información de la Factura -->
    <div class="col-lg-4 mb-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-info-circle"></i> Información General</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="text-muted small">Número de Factura</label>
                    <h4><?php echo htmlspecialchars($factura['numero_factura']); ?></h4>
                </div>
                
                <div class="mb-3">
                    <label class="text-muted small">Estado</label>
                    <div>
                        <?php if ($factura['estado'] === 'PAGADA'): ?>
                            <span class="badge bg-success fs-6">PAGADA</span>
                        <?php else: ?>
                            <span class="badge bg-danger fs-6">ANULADA</span>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="text-muted small">Fecha y Hora</label>
                    <div>
                        <i class="bi bi-calendar"></i> <?php echo date('d/m/Y', strtotime($factura['fecha'])); ?><br>
                        <i class="bi bi-clock"></i> <?php echo date('H:i:s', strtotime($factura['fecha'])); ?>
                    </div>
                </div>
                
                <hr>
                
                <div class="mb-2">
                    <label class="text-muted small">Cliente</label>
                    <div><strong><?php echo htmlspecialchars($factura['cliente_nombre']); ?></strong></div>
                </div>
                
                <div class="mb-2">
                    <label class="text-muted small">Documento</label>
                    <div><?php echo htmlspecialchars($factura['cliente_documento'] ?: 'N/A'); ?></div>
                </div>
            </div>
        </div>

        <!-- Totales -->
        <div class="card mt-3">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="bi bi-calculator"></i> Totales</h5>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span>Subtotal:</span>
                    <strong>$<?php echo number_format($factura['subtotal'], 2); ?></strong>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Impuesto:</span>
                    <strong>$<?php echo number_format($factura['impuesto'], 2); ?></strong>
                </div>
                <hr>
                <div class="d-flex justify-content-between">
                    <strong class="fs-5">Total:</strong>
                    <strong class="text-success fs-4">$<?php echo number_format($factura['total'], 2); ?></strong>
                </div>
            </div>
        </div>

        <!-- Acciones -->
        <?php if ($factura['estado'] === 'PAGADA'): ?>
        <div class="card mt-3 border-danger">
            <div class="card-body">
                <h6 class="text-danger"><i class="bi bi-exclamation-triangle"></i> Zona de Peligro</h6>
                <p class="small text-muted mb-2">Anular esta factura devolverá el stock de los productos.</p>
                <a href="index.php?page=factura_anular&id=<?php echo $factura['id']; ?>" 
                   class="btn btn-danger btn-sm w-100"
                   onclick="return confirm('¿Está seguro de anular esta factura? Esta acción devolverá el stock de los productos.');">
                    <i class="bi bi-x-circle"></i> Anular Factura
                </a>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Detalles de Productos -->
    <div class="col-lg-8 mb-4">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="bi bi-cart"></i> Productos</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Código</th>
                                <th>Producto</th>
                                <th>Precio Unit.</th>
                                <th>Cantidad</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($factura['detalles'] as $detalle): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($detalle['producto_codigo']); ?></strong></td>
                                <td><?php echo htmlspecialchars($detalle['producto_nombre']); ?></td>
                                <td>$<?php echo number_format($detalle['precio_unitario'], 2); ?></td>
                                <td>
                                    <span class="badge bg-primary"><?php echo $detalle['cantidad']; ?></span>
                                </td>
                                <td><strong>$<?php echo number_format($detalle['subtotal'], 2); ?></strong></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="4" class="text-end">Subtotal:</th>
                                <th>$<?php echo number_format($factura['subtotal'], 2); ?></th>
                            </tr>
                            <tr>
                                <th colspan="4" class="text-end">Impuesto:</th>
                                <th>$<?php echo number_format($factura['impuesto'], 2); ?></th>
                            </tr>
                            <tr class="table-success">
                                <th colspan="4" class="text-end">Total:</th>
                                <th class="fs-5">$<?php echo number_format($factura['total'], 2); ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <!-- Información Adicional -->
        <div class="card mt-3">
            <div class="card-body">
                <h6 class="card-title">Información Adicional</h6>
                <div class="row">
                    <div class="col-md-6">
                        <small class="text-muted">Total de Items:</small>
                        <div><strong><?php echo count($factura['detalles']); ?></strong></div>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted">Total de Productos:</small>
                        <div>
                            <strong>
                                <?php 
                                $totalProductos = 0;
                                foreach ($factura['detalles'] as $detalle) {
                                    $totalProductos += $detalle['cantidad'];
                                }
                                echo $totalProductos;
                                ?>
                            </strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
