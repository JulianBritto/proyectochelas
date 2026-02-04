/**
 * Sistema de Inventario - JavaScript Principal
 */

// Esperar a que el DOM esté completamente cargado
document.addEventListener('DOMContentLoaded', function() {
    
    // Inicializar tooltips de Bootstrap
    initTooltips();
    
    // Auto-cerrar alertas después de 5 segundos
    autoCloseAlerts();
    
    // Confirmar eliminaciones
    confirmDelete();
    
    // Formatear números en inputs
    formatNumberInputs();
    
    // Validar formularios
    validateForms();
});

/**
 * Inicializar tooltips de Bootstrap
 */
function initTooltips() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
}

/**
 * Auto-cerrar alertas después de 5 segundos
 */
function autoCloseAlerts() {
    const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
}

/**
 * Confirmar eliminaciones
 */
function confirmDelete() {
    const deleteLinks = document.querySelectorAll('a[href*="eliminar"], a[href*="anular"]');
    deleteLinks.forEach(link => {
        if (!link.hasAttribute('onclick')) {
            link.addEventListener('click', function(e) {
                if (!confirm('¿Está seguro de realizar esta acción?')) {
                    e.preventDefault();
                    return false;
                }
            });
        }
    });
}

/**
 * Formatear inputs numéricos
 */
function formatNumberInputs() {
    const numberInputs = document.querySelectorAll('input[type="number"]');
    numberInputs.forEach(input => {
        input.addEventListener('blur', function() {
            if (this.value && this.step === '0.01') {
                this.value = parseFloat(this.value).toFixed(2);
            }
        });
    });
}

/**
 * Validar formularios
 */
function validateForms() {
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!form.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    });
}

/**
 * Buscar en tabla
 * @param {string} inputId - ID del input de búsqueda
 * @param {string} tableId - ID de la tabla
 */
function searchTable(inputId, tableId) {
    const input = document.getElementById(inputId);
    const table = document.getElementById(tableId);
    
    if (!input || !table) return;
    
    input.addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase();
        const rows = table.querySelectorAll('tbody tr');
        
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchTerm) ? '' : 'none';
        });
    });
}

/**
 * Formatear moneda
 * @param {number} amount - Cantidad a formatear
 * @returns {string} - Cantidad formateada
 */
function formatCurrency(amount) {
    return new Intl.NumberFormat('es-PE', {
        style: 'currency',
        currency: 'PEN'
    }).format(amount);
}

/**
 * Formatear fecha
 * @param {string} dateString - Fecha en formato string
 * @returns {string} - Fecha formateada
 */
function formatDate(dateString) {
    const date = new Date(dateString);
    return new Intl.DateTimeFormat('es-PE', {
        year: 'numeric',
        month: '2-digit',
        day: '2-digit',
        hour: '2-digit',
        minute: '2-digit'
    }).format(date);
}

/**
 * Mostrar notificación
 * @param {string} message - Mensaje a mostrar
 * @param {string} type - Tipo de alerta (success, danger, warning, info)
 */
function showNotification(message, type = 'info') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
    alertDiv.setAttribute('role', 'alert');
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    const container = document.querySelector('.container-fluid');
    if (container) {
        container.insertBefore(alertDiv, container.firstChild);
        
        // Auto-cerrar después de 5 segundos
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alertDiv);
            bsAlert.close();
        }, 5000);
    }
}

/**
 * Validar stock antes de agregar a factura
 * @param {number} productoId - ID del producto
 * @param {number} cantidad - Cantidad solicitada
 * @returns {Promise<boolean>} - True si hay stock suficiente
 */
async function validarStock(productoId, cantidad) {
    try {
        const response = await fetch(`index.php?page=productos&action=obtener&id=${productoId}`);
        const producto = await response.json();
        
        if (producto && producto.stock >= cantidad) {
            return true;
        }
        
        showNotification(`Stock insuficiente. Disponible: ${producto.stock}`, 'warning');
        return false;
    } catch (error) {
        console.error('Error al validar stock:', error);
        return false;
    }
}

/**
 * Calcular totales de factura
 * @param {Array} productos - Array de productos
 * @param {number} impuestoPorcentaje - Porcentaje de impuesto
 * @returns {Object} - Objeto con subtotal, impuesto y total
 */
function calcularTotalesFactura(productos, impuestoPorcentaje = 18) {
    let subtotal = 0;
    
    productos.forEach(producto => {
        subtotal += producto.cantidad * producto.precio_unitario;
    });
    
    const impuesto = subtotal * (impuestoPorcentaje / 100);
    const total = subtotal + impuesto;
    
    return {
        subtotal: subtotal.toFixed(2),
        impuesto: impuesto.toFixed(2),
        total: total.toFixed(2)
    };
}

/**
 * Exportar tabla a CSV
 * @param {string} tableId - ID de la tabla
 * @param {string} filename - Nombre del archivo
 */
function exportTableToCSV(tableId, filename = 'export.csv') {
    const table = document.getElementById(tableId);
    if (!table) return;
    
    let csv = [];
    const rows = table.querySelectorAll('tr');
    
    rows.forEach(row => {
        const cols = row.querySelectorAll('td, th');
        const csvRow = [];
        cols.forEach(col => {
            csvRow.push(col.textContent.trim());
        });
        csv.push(csvRow.join(','));
    });
    
    const csvContent = csv.join('\n');
    const blob = new Blob([csvContent], { type: 'text/csv' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = filename;
    a.click();
    window.URL.revokeObjectURL(url);
}

/**
 * Imprimir elemento
 * @param {string} elementId - ID del elemento a imprimir
 */
function printElement(elementId) {
    const element = document.getElementById(elementId);
    if (!element) return;
    
    const printWindow = window.open('', '', 'height=600,width=800');
    printWindow.document.write('<html><head><title>Imprimir</title>');
    printWindow.document.write('<link rel="stylesheet" href="assets/css/style.css">');
    printWindow.document.write('</head><body>');
    printWindow.document.write(element.innerHTML);
    printWindow.document.write('</body></html>');
    printWindow.document.close();
    printWindow.print();
}

/**
 * Debounce function para optimizar búsquedas
 * @param {Function} func - Función a ejecutar
 * @param {number} wait - Tiempo de espera en ms
 * @returns {Function}
 */
function debounce(func, wait = 300) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

/**
 * Validar formulario de producto
 */
function validarFormularioProducto() {
    const form = document.getElementById('formProducto');
    if (!form) return;
    
    form.addEventListener('submit', function(e) {
        const codigo = document.getElementById('codigo').value.trim();
        const nombre = document.getElementById('nombre').value.trim();
        const precio = parseFloat(document.getElementById('precio').value);
        const stock = parseInt(document.getElementById('stock').value);
        
        if (!codigo || !nombre) {
            e.preventDefault();
            showNotification('Por favor complete todos los campos obligatorios', 'danger');
            return false;
        }
        
        if (precio < 0 || stock < 0) {
            e.preventDefault();
            showNotification('Los valores no pueden ser negativos', 'danger');
            return false;
        }
    });
}

/**
 * Resaltar filas con stock bajo
 */
function highlightLowStock() {
    const rows = document.querySelectorAll('table tbody tr');
    rows.forEach(row => {
        const stockCell = row.querySelector('td:nth-child(5)'); // Columna de stock
        if (stockCell) {
            const badge = stockCell.querySelector('.badge');
            if (badge && (badge.classList.contains('bg-danger') || badge.classList.contains('bg-warning'))) {
                row.style.backgroundColor = '#fff3cd';
            }
        }
    });
}

// Ejecutar funciones adicionales al cargar
document.addEventListener('DOMContentLoaded', function() {
    highlightLowStock();
    validarFormularioProducto();
});

// Exportar funciones para uso global
window.searchTable = searchTable;
window.formatCurrency = formatCurrency;
window.formatDate = formatDate;
window.showNotification = showNotification;
window.validarStock = validarStock;
window.calcularTotalesFactura = calcularTotalesFactura;
window.exportTableToCSV = exportTableToCSV;
window.printElement = printElement;
