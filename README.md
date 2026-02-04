# Sistema de Inventario - Aplicación de Escritorio con PHP

## Descripción
Sistema de inventario completo con gestión de productos y generación de facturas. Aplicación de escritorio desarrollada con PHP y SQLite.

## Características
- ✅ Gestión completa de productos (Agregar, Editar, Eliminar, Listar)
- ✅ Generación de facturas
- ✅ Base de datos local SQLite (no requiere servidor)
- ✅ Interfaz moderna y responsive
- ✅ Búsqueda de productos
- ✅ Impresión de facturas

## Requisitos
- PHP Desktop (incluye PHP y Chromium)
- Windows 7 o superior

## Instalación

### Opción 1: Desarrollo con XAMPP (para desarrollo)
1. Coloca este proyecto en `C:\xampp\htdocs\ProyectoChelas`
2. Accede a `http://localhost/ProyectoChelas/www/`
3. La base de datos SQLite se creará automáticamente

### Opción 2: Aplicación de Escritorio (para distribución)
1. Descarga PHP Desktop desde: https://github.com/cztomczak/phpdesktop/releases
2. Extrae PHP Desktop en una carpeta
3. Copia la carpeta `www` de este proyecto a la carpeta de PHP Desktop
4. Copia el archivo `settings.json` a la carpeta de PHP Desktop
5. Ejecuta `phpdesktop-chrome.exe`

## Estructura del Proyecto
```
ProyectoChelas/
├── www/                          # Aplicación principal
│   ├── index.php                 # Dashboard
│   ├── config/
│   │   └── database.php          # Conexión SQLite
│   ├── controllers/
│   │   ├── ProductoController.php
│   │   └── FacturaController.php
│   ├── models/
│   │   ├── Producto.php
│   │   └── Factura.php
│   ├── views/
│   │   ├── productos/
│   │   └── facturas/
│   ├── assets/
│   │   ├── css/
│   │   └── js/
│   └── database/
│       └── inventario.db         # Base de datos SQLite
└── settings.json                 # Configuración PHP Desktop
```

## Uso
1. **Productos**: Gestiona tu inventario desde el menú "Productos"
2. **Facturas**: Crea facturas seleccionando productos desde el menú "Facturas"
3. **Dashboard**: Visualiza estadísticas generales

## Tecnologías
- PHP 8.x
- SQLite 3
- Bootstrap 5
- JavaScript (Vanilla)
- PHP Desktop (para versión escritorio)

## Autor
Desarrollado para gestión de inventario local
