<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Factura <?php echo htmlspecialchars($factura['numero_factura']); ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            font-size: 12px;
        }
        
        .factura-container {
            max-width: 800px;
            margin: 0 auto;
            border: 2px solid #333;
            padding: 20px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }
        
        .header h1 {
            font-size: 24px;
            margin-bottom: 10px;
        }
        
        .header .numero-factura {
            font-size: 18px;
            font-weight: bold;
            color: #0066cc;
        }
        
        .info-section {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
        }
        
        .info-box {
            width: 48%;
        }
        
        .info-box h3 {
            font-size: 14px;
            margin-bottom: 10px;
            color: #333;
            border-bottom: 1px solid #ccc;
            padding-bottom: 5px;
        }
        
        .info-box p {
            margin: 5px 0;
        }
        
        .info-box .label {
            font-weight: bold;
            display: inline-block;
            width: 120px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        table thead {
            background-color: #f0f0f0;
        }
        
        table th, table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        
        table th {
            font-weight: bold;
        }
        
        table td.text-right, table th.text-right {
            text-align: right;
        }
        
        table td.text-center, table th.text-center {
            text-align: center;
        }
        
        .totales {
            float: right;
            width: 300px;
            margin-top: 20px;
        }
        
        .totales table {
            margin-bottom: 0;
        }
        
        .totales .total-final {
            background-color: #4CAF50;
            color: white;
            font-size: 16px;
            font-weight: bold;
        }
        
        .footer {
            clear: both;
            margin-top: 50px;
            padding-top: 20px;
            border-top: 1px solid #ccc;
            text-align: center;
            font-size: 11px;
            color: #666;
        }
        
        .estado {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 3px;
            font-weight: bold;
            font-size: 14px;
        }
        
        .estado.pagada {
            background-color: #4CAF50;
            color: white;
        }
        
        .estado.anulada {
            background-color: #f44336;
            color: white;
        }
        
        @media print {
            body {
                padding: 0;
            }
            
            .no-print {
                display: none;
            }
            
            .factura-container {
                border: none;
            }
        }
    </style>
</head>
<body>
    <div class="factura-container">
        <!-- Botón de Imprimir -->
        <div class="no-print" style="text-align: right; margin-bottom: 20px;">
            <button onclick="window.print()" style="padding: 10px 20px; background-color: #0066cc; color: white; border: none; border-radius: 5px; cursor: pointer;">
                Imprimir Factura
            </button>
            <button onclick="window.close()" style="padding: 10px 20px; background-color: #666; color: white; border: none; border-radius: 5px; cursor: pointer; margin-left: 10px;">
                Cerrar
            </button>
        </div>

        <!-- Encabezado -->
        <div class="header">
            <h1>SISTEMA DE INVENTARIO</h1>
            <p>Sistema de Gestión de Inventario y Facturas</p>
            <div style="margin-top: 15px;">
                <div class="numero-factura">FACTURA N° <?php echo htmlspecialchars($factura['numero_factura']); ?></div>
                <span class="estado <?php echo strtolower($factura['estado']); ?>">
                    <?php echo htmlspecialchars($factura['estado']); ?>
                </span>
            </div>
        </div>

        <!-- Información -->
        <div class="info-section">
            <div class="info-box">
                <h3>Información de la Factura</h3>
                <p><span class="label">Fecha:</span> <?php echo date('d/m/Y', strtotime($factura['fecha'])); ?></p>
                <p><span class="label">Hora:</span> <?php echo date('H:i:s', strtotime($factura['fecha'])); ?></p>
                <p><span class="label">Estado:</span> <?php echo htmlspecialchars($factura['estado']); ?></p>
            </div>
            
            <div class="info-box">
                <h3>Datos del Cliente</h3>
                <p><span class="label">Nombre:</span> <?php echo htmlspecialchars($factura['cliente_nombre']); ?></p>
                <p><span class="label">Documento:</span> <?php echo htmlspecialchars($factura['cliente_documento'] ?: 'N/A'); ?></p>
            </div>
        </div>

        <!-- Tabla de Productos -->
        <table>
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Descripción</th>
                    <th class="text-center">Cantidad</th>
                    <th class="text-right">Precio Unit.</th>
                    <th class="text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($factura['detalles'] as $detalle): ?>
                <tr>
                    <td><?php echo htmlspecialchars($detalle['producto_codigo']); ?></td>
                    <td><?php echo htmlspecialchars($detalle['producto_nombre']); ?></td>
                    <td class="text-center"><?php echo $detalle['cantidad']; ?></td>
                    <td class="text-right">$<?php echo number_format($detalle['precio_unitario'], 2); ?></td>
                    <td class="text-right">$<?php echo number_format($detalle['subtotal'], 2); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Totales -->
        <div class="totales">
            <table>
                <tr>
                    <td><strong>Subtotal:</strong></td>
                    <td class="text-right">$<?php echo number_format($factura['subtotal'], 2); ?></td>
                </tr>
                <tr>
                    <td><strong>Impuesto (<?php echo number_format(($factura['impuesto'] / $factura['subtotal']) * 100, 0); ?>%):</strong></td>
                    <td class="text-right">$<?php echo number_format($factura['impuesto'], 2); ?></td>
                </tr>
                <tr class="total-final">
                    <td><strong>TOTAL:</strong></td>
                    <td class="text-right"><strong>$<?php echo number_format($factura['total'], 2); ?></strong></td>
                </tr>
            </table>
        </div>

        <!-- Pie de Página -->
        <div class="footer">
            <p><strong>Gracias por su compra</strong></p>
            <p>Sistema de Inventario - Factura generada electrónicamente</p>
            <p>Fecha de impresión: <?php echo date('d/m/Y H:i:s'); ?></p>
        </div>
    </div>

    <script>
        // Auto-imprimir al cargar (opcional)
        // window.onload = function() { window.print(); }
    </script>
</body>
</html>
