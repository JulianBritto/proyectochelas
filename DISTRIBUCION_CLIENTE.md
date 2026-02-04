# 📦 Guía de Distribución al Cliente

## 🎯 Objetivo
Esta guía te ayudará a preparar y entregar el Sistema de Inventario a tu cliente de forma profesional y fácil de usar.

---

## 🚀 Método Recomendado: PHP Desktop

### ✅ Ventajas para el Cliente:
- ✅ No necesita instalar XAMPP
- ✅ No necesita conocimientos técnicos
- ✅ Funciona como aplicación de Windows nativa
- ✅ Base de datos incluida (SQLite)
- ✅ No requiere conexión a internet
- ✅ Fácil de usar (doble clic y listo)

---

## 📋 Pasos para Preparar la Distribución

### 1. Descargar PHP Desktop

1. Ve a: https://github.com/cztomczak/phpdesktop/releases
2. Descarga: `phpdesktop-chrome-xxx-msvc2015.zip` (versión más reciente)
3. Extrae en una carpeta temporal

### 2. Configurar la Aplicación

```
Estructura que debes crear:
SistemaInventario/
├── phpdesktop-chrome.exe
├── settings.json (del proyecto)
├── www/ (carpeta completa del proyecto)
│   ├── index.php
│   ├── config/
│   ├── models/
│   ├── controllers/
│   ├── views/
│   ├── assets/
│   └── database/
│       └── .gitkeep
├── php/ (viene con PHP Desktop)
└── README_CLIENTE.txt (crear este archivo)
```

### 3. Crear README_CLIENTE.txt

Crea un archivo `README_CLIENTE.txt` con este contenido:

```txt
═══════════════════════════════════════════════════════
    SISTEMA DE INVENTARIO - INSTRUCCIONES DE USO
═══════════════════════════════════════════════════════

INSTALACIÓN:
1. Extrae esta carpeta en cualquier ubicación de tu PC
   (Recomendado: C:\SistemaInventario\)

2. Ejecuta el archivo: phpdesktop-chrome.exe

3. ¡Listo! El sistema se abrirá automáticamente

═══════════════════════════════════════════════════════

USO BÁSICO:

PRODUCTOS:
- Agregar: Menú "Productos" > "Nuevo Producto"
- Editar: Clic en el ícono de lápiz
- Eliminar: Clic en el ícono de basura

FACTURAS:
- Crear: Menú "Facturas" > "Nueva Factura"
- Ver: Clic en el ícono de ojo
- Imprimir: Clic en el ícono de impresora
- Anular: Clic en "Anular Factura" (devuelve el stock)

DASHBOARD:
- Vista general de tu inventario
- Estadísticas de ventas
- Alertas de stock bajo

═══════════════════════════════════════════════════════

BACKUP DE DATOS:

¡IMPORTANTE! Tus datos están en:
www\database\inventario.db

Para hacer backup:
1. Copia el archivo "inventario.db"
2. Guárdalo en un lugar seguro
3. Hazlo periódicamente (diario/semanal)

Para restaurar backup:
1. Cierra la aplicación
2. Reemplaza "inventario.db" con tu backup
3. Abre la aplicación nuevamente

═══════════════════════════════════════════════════════

SOLUCIÓN DE PROBLEMAS:

Problema: La aplicación no abre
Solución: Verifica que no esté bloqueada por antivirus

Problema: No puedo agregar productos
Solución: Verifica que la carpeta no esté en "Solo lectura"

Problema: Perdí mis datos
Solución: Restaura el último backup de inventario.db

═══════════════════════════════════════════════════════

SOPORTE:
Para ayuda adicional, contacta a tu proveedor del sistema.

Versión: 1.0.0
Fecha: [FECHA ACTUAL]

═══════════════════════════════════════════════════════
```

### 4. Personalizar settings.json

Edita `settings.json` para personalizar:

```json
{
    "application": {
        "name": "Sistema de Inventario - [NOMBRE DEL CLIENTE]",
        "description": "Sistema de gestión de inventario",
        "version": "1.0.0"
    },
    "main_window": {
        "title": "Sistema de Inventario - [NOMBRE DEL CLIENTE]",
        "icon": "",
        "default_size": [1200, 800],
        "center_on_screen": true
    }
}
```

### 5. Agregar Ícono Personalizado (Opcional)

1. Crea o descarga un ícono `.ico` de 256x256
2. Nómbralo `icon.ico`
3. Colócalo en la raíz junto a `phpdesktop-chrome.exe`
4. En `settings.json`, actualiza:
   ```json
   "icon": "icon.ico"
   ```

---

## 📦 Empaquetar para Distribución

### Opción 1: Archivo ZIP

1. Comprime toda la carpeta `SistemaInventario`
2. Nombra el archivo: `SistemaInventario_v1.0.zip`
3. Envía al cliente por email, USB, o nube

### Opción 2: Instalador (Avanzado)

Usa herramientas como:
- **Inno Setup** (gratis): https://jrsoftware.org/isinfo.php
- **NSIS** (gratis): https://nsis.sourceforge.io/

Script básico de Inno Setup:
```iss
[Setup]
AppName=Sistema de Inventario
AppVersion=1.0
DefaultDirName={pf}\SistemaInventario
DefaultGroupName=Sistema de Inventario
OutputBaseFilename=SistemaInventario_Setup

[Files]
Source: "SistemaInventario\*"; DestDir: "{app}"; Flags: recursesubdirs

[Icons]
Name: "{group}\Sistema de Inventario"; Filename: "{app}\phpdesktop-chrome.exe"
Name: "{commondesktop}\Sistema de Inventario"; Filename: "{app}\phpdesktop-chrome.exe"
```

---

## 📧 Email de Entrega al Cliente

```
Asunto: Sistema de Inventario - Instalación y Uso

Estimado/a [NOMBRE DEL CLIENTE],

Adjunto encontrarás el Sistema de Inventario que solicitaste.

INSTALACIÓN:
1. Descarga el archivo adjunto
2. Extrae el contenido en tu PC
3. Ejecuta "phpdesktop-chrome.exe"
4. ¡Listo!

CARACTERÍSTICAS:
✓ Gestión completa de productos
✓ Generación de facturas
✓ Control de stock automático
✓ Reportes y estadísticas
✓ Impresión de facturas

IMPORTANTE - BACKUP:
Tus datos están en: www\database\inventario.db
Te recomiendo hacer copias de seguridad periódicas de este archivo.

SOPORTE:
Si tienes alguna duda o problema, no dudes en contactarme.

Saludos,
[TU NOMBRE]
[TU CONTACTO]
```

---

## 🎓 Capacitación al Cliente

### Sesión de Capacitación (30-45 minutos)

#### 1. Introducción (5 min)
- Mostrar el dashboard
- Explicar la navegación básica

#### 2. Gestión de Productos (10 min)
- Crear un producto de ejemplo
- Editar un producto
- Explicar stock mínimo

#### 3. Generación de Facturas (15 min)
- Crear una factura paso a paso
- Mostrar cómo se actualiza el stock
- Imprimir una factura

#### 4. Reportes y Consultas (5 min)
- Mostrar estadísticas del dashboard
- Explicar alertas de stock bajo

#### 5. Backup y Mantenimiento (5 min)
- Mostrar dónde está la base de datos
- Enseñar a hacer backup
- Explicar cómo restaurar

#### 6. Preguntas y Respuestas (5 min)

---

## 📝 Checklist de Entrega

Antes de entregar al cliente, verifica:

- [ ] PHP Desktop configurado correctamente
- [ ] `settings.json` personalizado con nombre del cliente
- [ ] `README_CLIENTE.txt` incluido
- [ ] Base de datos funciona correctamente
- [ ] Datos de ejemplo incluidos (o eliminados según preferencia)
- [ ] Aplicación probada completamente
- [ ] Ícono personalizado (opcional)
- [ ] Documentación incluida
- [ ] Backup inicial creado
- [ ] Capacitación programada

---

## 🔧 Mantenimiento Post-Entrega

### Actualizaciones

Si necesitas actualizar la aplicación:

1. **Backup primero:**
   - Pide al cliente que haga backup de `inventario.db`

2. **Actualizar archivos:**
   - Reemplaza solo los archivos de código (PHP, CSS, JS)
   - NO reemplaces la carpeta `database`

3. **Probar:**
   - Verifica que todo funcione correctamente

### Soporte Remoto

Herramientas recomendadas:
- **TeamViewer** (gratis para uso personal)
- **AnyDesk** (gratis para uso personal)
- **Chrome Remote Desktop**

---

## 💰 Licenciamiento (Opcional)

Si quieres proteger tu código:

### Opción 1: Ofuscar PHP
```bash
# Usar herramientas como:
- PHP Obfuscator
- ionCube
- Zend Guard
```

### Opción 2: Licencia de Uso

Crea un archivo `LICENCIA.txt`:
```
LICENCIA DE USO

Este software es propiedad de [TU NOMBRE/EMPRESA]

Términos:
- Uso permitido para un solo equipo
- Prohibida la redistribución
- Prohibida la ingeniería inversa
- Soporte incluido por [X] meses

Fecha de licencia: [FECHA]
Licenciado a: [NOMBRE DEL CLIENTE]
```

---

## 📊 Seguimiento Post-Venta

### Primera Semana:
- Llamar al cliente para verificar que todo funciona
- Resolver dudas iniciales

### Primer Mes:
- Verificar que esté haciendo backups
- Preguntar si necesita funcionalidades adicionales

### Mantenimiento:
- Ofrecer actualizaciones periódicas
- Soporte técnico según acuerdo

---

## 🎁 Extras para el Cliente

### Incluir en el paquete:

1. **Manual de Usuario PDF** (crear con Word/LibreOffice)
2. **Video Tutorial** (grabar con OBS Studio)
3. **Plantilla de Backup** (script .bat para backup automático)
4. **Acceso Directo** personalizado en el escritorio

### Script de Backup Automático (backup.bat):

```batch
@echo off
echo ========================================
echo   BACKUP SISTEMA DE INVENTARIO
echo ========================================
echo.

set FECHA=%date:~-4%%date:~3,2%%date:~0,2%
set ORIGEN=www\database\inventario.db
set DESTINO=Backups\inventario_%FECHA%.db

if not exist "Backups" mkdir Backups

copy "%ORIGEN%" "%DESTINO%"

echo.
echo Backup completado: %DESTINO%
echo.
pause
```

---

## ✅ Resumen Final

**Para una entrega profesional:**

1. ✅ Aplicación completamente funcional
2. ✅ Documentación clara y completa
3. ✅ Capacitación al cliente
4. ✅ Sistema de backup explicado
5. ✅ Soporte post-venta definido
6. ✅ Actualizaciones planificadas

**¡Tu cliente estará satisfecho y tu trabajo será profesional!** 🎉

---

## 📞 Contacto y Soporte

Mantén un canal de comunicación abierto:
- Email de soporte
- Teléfono/WhatsApp
- Horario de atención
- Tiempo de respuesta esperado

**¡Éxito con tu entrega!** 🚀
