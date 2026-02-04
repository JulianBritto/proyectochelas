# 📦 Guía de Instalación - Sistema de Inventario

## 🎯 Descripción
Sistema de inventario completo con gestión de productos y generación de facturas, desarrollado con PHP y SQLite. **No requiere servidor de base de datos** - funciona con una base de datos local en archivo.

---

## 📋 Requisitos

### Para Desarrollo (con XAMPP)
- XAMPP (incluye PHP 7.4 o superior)
- Navegador web moderno
- Windows 7 o superior

### Para Distribución (Aplicación de Escritorio)
- PHP Desktop (se descarga gratis)
- Windows 7 o superior

---

## 🚀 Opción 1: Instalación para Desarrollo (XAMPP)

### Paso 1: Verificar XAMPP
1. Asegúrate de tener XAMPP instalado
2. Abre el Panel de Control de XAMPP
3. Inicia el servicio **Apache** (NO necesitas MySQL)

### Paso 2: Copiar el Proyecto
1. Copia la carpeta `ProyectoChelas` a `C:\xampp\htdocs\`
2. La ruta final debe ser: `C:\xampp\htdocs\ProyectoChelas\`

### Paso 3: Acceder a la Aplicación
1. Abre tu navegador
2. Visita: `http://localhost/ProyectoChelas/www/`
3. ¡Listo! La aplicación creará automáticamente la base de datos SQLite

### Estructura en XAMPP:
```
C:\xampp\htdocs\ProyectoChelas\
├── www/
│   ├── index.php          <- Página principal
│   ├── config/
│   ├── models/
│   ├── controllers/
│   ├── views/
│   ├── assets/
│   └── database/
│       └── inventario.db  <- Se crea automáticamente
├── README.md
└── INSTALACION.md
```

---

## 💻 Opción 2: Aplicación de Escritorio (PHP Desktop)

### Paso 1: Descargar PHP Desktop
1. Ve a: https://github.com/cztomczak/phpdesktop/releases
2. Descarga la última versión: `phpdesktop-chrome-xxx.zip`
3. Extrae el archivo ZIP en una carpeta (ej: `C:\SistemaInventario\`)

### Paso 2: Configurar la Aplicación
1. Dentro de la carpeta extraída, encontrarás una carpeta llamada `www`
2. **ELIMINA** el contenido de esa carpeta `www`
3. **COPIA** todo el contenido de `ProyectoChelas/www/` a la carpeta `www` de PHP Desktop
4. **COPIA** el archivo `settings.json` de `ProyectoChelas/` a la raíz de PHP Desktop

### Estructura Final:
```
C:\SistemaInventario\
├── phpdesktop-chrome.exe  <- Ejecutable principal
├── settings.json          <- Configuración (copiado)
├── www/                   <- Carpeta de la aplicación
│   ├── index.php
│   ├── config/
│   ├── models/
│   ├── controllers/
│   ├── views/
│   ├── assets/
│   └── database/
│       └── inventario.db  <- Se crea automáticamente
└── php/                   <- PHP incluido
```

### Paso 3: Ejecutar la Aplicación
1. Haz doble clic en `phpdesktop-chrome.exe`
2. La aplicación se abrirá como una ventana de escritorio
3. ¡Listo! Ya tienes tu sistema de inventario funcionando

### Paso 4: Crear Acceso Directo (Opcional)
1. Clic derecho en `phpdesktop-chrome.exe`
2. Selecciona "Crear acceso directo"
3. Mueve el acceso directo al Escritorio
4. Renómbralo a "Sistema de Inventario"

---

## 🗄️ Base de Datos SQLite

### Ventajas de SQLite:
✅ **No requiere instalación** de servidor de base de datos  
✅ **No requiere configuración** adicional  
✅ **Portátil** - es solo un archivo  
✅ **Rápido** para aplicaciones pequeñas y medianas  
✅ **Ideal para aplicaciones de escritorio**  

### Ubicación de la Base de Datos:
- La base de datos se crea automáticamente en: `www/database/inventario.db`
- Es un archivo único que contiene todos los datos
- Puedes hacer backup simplemente copiando este archivo

### Datos de Ejemplo:
La aplicación incluye datos de ejemplo al iniciar por primera vez:
- 5 productos de muestra
- Puedes eliminarlos o modificarlos según necesites

---

## 📱 Uso de la Aplicación

### Dashboard
- Vista general del inventario
- Estadísticas de productos y ventas
- Alertas de stock bajo
- Accesos rápidos

### Gestión de Productos
1. **Agregar Producto:**
   - Clic en "Nuevo Producto"
   - Completa el formulario
   - Guarda

2. **Editar Producto:**
   - Clic en el ícono de lápiz
   - Modifica los datos
   - Actualiza

3. **Eliminar Producto:**
   - Clic en el ícono de basura
   - Confirma la eliminación
   - (No se puede eliminar si está en facturas)

### Gestión de Facturas
1. **Crear Factura:**
   - Clic en "Nueva Factura"
   - Ingresa datos del cliente
   - Selecciona productos y cantidades
   - Genera la factura

2. **Ver Factura:**
   - Clic en el ícono de ojo
   - Visualiza todos los detalles

3. **Imprimir Factura:**
   - Clic en el ícono de impresora
   - Se abre ventana de impresión

4. **Anular Factura:**
   - Clic en el ícono de anular
   - Confirma la acción
   - El stock se devuelve automáticamente

---

## 🔧 Solución de Problemas

### Error: "No se puede conectar a la base de datos"
**Solución:** Verifica que la carpeta `www/database/` tenga permisos de escritura

### Error: "Página no encontrada"
**Solución:** 
- En XAMPP: Verifica que Apache esté corriendo
- En PHP Desktop: Verifica que `settings.json` esté en la raíz

### La base de datos no se crea
**Solución:**
1. Crea manualmente la carpeta `www/database/`
2. Dale permisos de escritura
3. Recarga la aplicación

### Los estilos no se cargan
**Solución:** Verifica que la carpeta `www/assets/` exista con sus subcarpetas `css/` y `js/`

---

## 📦 Distribución a Clientes

### Opción Recomendada: PHP Desktop

1. **Preparar el paquete:**
   - Copia toda la carpeta de PHP Desktop configurada
   - Incluye un archivo README con instrucciones básicas
   - Comprime en ZIP

2. **Instrucciones para el cliente:**
   ```
   1. Extrae el archivo ZIP
   2. Ejecuta phpdesktop-chrome.exe
   3. ¡Listo!
   ```

3. **Ventajas:**
   - No requiere instalación de XAMPP
   - No requiere conocimientos técnicos
   - Funciona como aplicación nativa
   - Base de datos incluida

### Backup de Datos:
Indica al cliente que haga backup del archivo:
`www/database/inventario.db`

---

## 🔐 Seguridad

### Recomendaciones:
1. **Para producción:** Desactiva los errores de PHP en `www/index.php`
2. **Backup regular:** Copia el archivo `inventario.db` periódicamente
3. **Permisos:** Asegura que solo usuarios autorizados accedan a la carpeta

---

## 📞 Soporte

### Archivos Importantes:
- `README.md` - Documentación general
- `INSTALACION.md` - Este archivo
- `www/config/database.php` - Configuración de BD
- `settings.json` - Configuración de PHP Desktop

### Logs:
- En PHP Desktop: Revisa `debug.log` en la raíz
- En XAMPP: Revisa los logs de Apache

---

## ✅ Checklist de Instalación

### Para Desarrollo (XAMPP):
- [ ] XAMPP instalado
- [ ] Apache iniciado
- [ ] Proyecto en `htdocs`
- [ ] Acceso a `http://localhost/ProyectoChelas/www/`
- [ ] Base de datos creada automáticamente

### Para Distribución (PHP Desktop):
- [ ] PHP Desktop descargado
- [ ] Carpeta `www` configurada
- [ ] `settings.json` copiado
- [ ] Aplicación ejecuta correctamente
- [ ] Base de datos se crea automáticamente

---

## 🎉 ¡Listo!

Tu sistema de inventario está funcionando. Ahora puedes:
- Gestionar productos
- Generar facturas
- Consultar estadísticas
- Imprimir documentos

**¡Disfruta tu nuevo sistema de inventario!** 🚀
