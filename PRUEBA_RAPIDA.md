# 🧪 Prueba Rápida del Sistema

## ✅ Checklist de Verificación

### 1. Verificar Instalación

#### Con XAMPP:
```
1. Abre: http://localhost/ProyectoChelas/www/
2. Deberías ver el Dashboard con estadísticas
3. Verifica que aparezcan 5 productos de ejemplo
```

#### Con PHP Desktop:
```
1. Ejecuta: phpdesktop-chrome.exe
2. La aplicación debe abrir en una ventana
3. Deberías ver el Dashboard
```

---

### 2. Probar Gestión de Productos

#### Crear Producto:
1. Clic en "Productos" en el menú
2. Clic en "Nuevo Producto"
3. Completa el formulario:
   - Código: `TEST001`
   - Nombre: `Producto de Prueba`
   - Descripción: `Este es un producto de prueba`
   - Precio: `10.50`
   - Stock: `50`
   - Stock Mínimo: `10`
4. Clic en "Guardar Producto"
5. ✅ Deberías ver el mensaje: "Producto creado exitosamente"

#### Editar Producto:
1. En la lista de productos, busca "Producto de Prueba"
2. Clic en el ícono de lápiz (editar)
3. Cambia el precio a `12.00`
4. Clic en "Actualizar Producto"
5. ✅ Deberías ver el mensaje: "Producto actualizado exitosamente"

#### Buscar Producto:
1. En la lista de productos, usa el buscador
2. Escribe: `TEST`
3. ✅ Deberías ver solo el producto TEST001

---

### 3. Probar Gestión de Facturas

#### Crear Factura:
1. Clic en "Facturas" en el menú
2. Clic en "Nueva Factura"
3. Completa datos del cliente:
   - Nombre: `Cliente de Prueba`
   - Documento: `12345678`
   - Impuesto: `18` (ya viene por defecto)
4. Agregar productos:
   - Selecciona un producto del dropdown
   - Cantidad: `2`
   - Clic en el botón "+"
5. Repite para agregar más productos
6. Verifica que el resumen se actualice automáticamente
7. Clic en "Generar Factura"
8. ✅ Deberías ver la factura creada con su número

#### Ver Factura:
1. En la lista de facturas, clic en el ícono de ojo
2. ✅ Deberías ver todos los detalles de la factura

#### Imprimir Factura:
1. En el detalle de la factura, clic en "Imprimir"
2. ✅ Se abre una nueva ventana con formato de impresión
3. Puedes usar Ctrl+P para imprimir o guardar como PDF

---

### 4. Verificar Stock Automático

#### Antes de crear factura:
1. Ve a "Productos"
2. Anota el stock de un producto (ej: Cerveza Pilsen tiene 100)

#### Crear factura con ese producto:
1. Crea una factura con 5 unidades de Cerveza Pilsen
2. Guarda la factura

#### Verificar stock actualizado:
1. Vuelve a "Productos"
2. ✅ El stock de Cerveza Pilsen ahora debe ser 95 (100 - 5)

---

### 5. Probar Anulación de Factura

#### Anular factura:
1. Ve a "Facturas"
2. Selecciona la factura que creaste
3. Clic en "Ver Detalle"
4. Clic en "Anular Factura"
5. Confirma la acción
6. ✅ La factura debe aparecer como "ANULADA"

#### Verificar devolución de stock:
1. Ve a "Productos"
2. ✅ El stock debe haberse devuelto (vuelve a 100)

---

### 6. Verificar Dashboard

1. Ve al Dashboard (inicio)
2. Verifica que muestre:
   - ✅ Total de productos
   - ✅ Stock total
   - ✅ Valor del inventario
   - ✅ Total de ventas
   - ✅ Productos con stock bajo (si hay)

---

### 7. Verificar Base de Datos

#### Ubicación:
```
www/database/inventario.db
```

#### Verificar que existe:
1. Navega a la carpeta `www/database/`
2. ✅ Debe existir el archivo `inventario.db`
3. El tamaño debe ser mayor a 0 KB

#### Hacer Backup (Prueba):
1. Copia el archivo `inventario.db`
2. Pégalo en otra ubicación
3. ✅ Este es tu backup

---

### 8. Probar Validaciones

#### Stock insuficiente:
1. Intenta crear una factura con más productos de los disponibles
2. ✅ Debe mostrar error: "Stock insuficiente"

#### Código duplicado:
1. Intenta crear un producto con código `TEST001` (ya existe)
2. ✅ Debe mostrar error: "El código ya existe"

#### Campos obligatorios:
1. Intenta crear un producto sin nombre
2. ✅ Debe mostrar error de validación

---

### 9. Probar Búsquedas

#### Buscar productos:
1. En la lista de productos, busca por:
   - Código: `PROD001`
   - Nombre: `Cerveza`
   - Descripción: `355ml`
2. ✅ Debe filtrar correctamente

#### Buscar facturas:
1. En la lista de facturas, busca por:
   - Número de factura
   - Nombre de cliente
   - Documento
2. ✅ Debe filtrar correctamente

---

### 10. Verificar Responsividad

#### Redimensionar ventana:
1. Reduce el tamaño de la ventana del navegador
2. ✅ La interfaz debe adaptarse (responsive)
3. ✅ Las tablas deben tener scroll horizontal si es necesario

---

## 🐛 Problemas Comunes y Soluciones

### Problema: No se ven los estilos
**Solución:**
```
1. Verifica que exista: www/assets/css/style.css
2. Recarga la página con Ctrl+F5
```

### Problema: Error al crear base de datos
**Solución:**
```
1. Verifica permisos de escritura en www/database/
2. En Windows: Clic derecho > Propiedades > Desmarcar "Solo lectura"
```

### Problema: Los productos no se agregan a la factura
**Solución:**
```
1. Verifica que el producto tenga stock > 0
2. Abre la consola del navegador (F12) y busca errores JavaScript
```

### Problema: La factura no se imprime
**Solución:**
```
1. Verifica que no haya bloqueador de pop-ups
2. Permite ventanas emergentes para este sitio
```

---

## 📊 Resultados Esperados

Al finalizar todas las pruebas, deberías tener:

- ✅ Al menos 6 productos (5 de ejemplo + 1 de prueba)
- ✅ Al menos 1 factura creada
- ✅ Base de datos funcionando correctamente
- ✅ Stock actualizándose automáticamente
- ✅ Todas las validaciones funcionando
- ✅ Búsquedas operativas
- ✅ Impresión de facturas funcionando

---

## 🎯 Prueba Final

### Flujo Completo:
1. Crear 3 productos nuevos
2. Crear 2 facturas con diferentes productos
3. Ver el dashboard actualizado
4. Imprimir una factura
5. Anular una factura
6. Verificar que el stock se devolvió
7. Editar un producto
8. Buscar productos y facturas

Si todo funciona correctamente: **¡Sistema 100% Operativo!** ✅

---

## 📝 Notas Adicionales

- Los datos de ejemplo se crean automáticamente la primera vez
- Puedes eliminar los productos de ejemplo si lo deseas
- La base de datos crece con el uso, considera hacer backups periódicos
- El archivo `inventario.db` contiene TODOS los datos del sistema

---

## 🆘 ¿Necesitas Ayuda?

Si algo no funciona:
1. Revisa el archivo `INSTALACION.md`
2. Verifica los logs de errores
3. Asegúrate de tener PHP 7.4 o superior
4. Verifica que SQLite esté habilitado en PHP

**¡Buena suerte con las pruebas!** 🚀
