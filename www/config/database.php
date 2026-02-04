<?php
/**
 * Configuración de Base de Datos SQLite
 * No requiere servidor - Base de datos local en archivo
 */

class Database {
    private static $instance = null;
    private $connection;
    private $dbPath;

    private function __construct() {
        // Ruta de la base de datos SQLite
        $this->dbPath = __DIR__ . '/../database/inventario.db';
        
        // Crear directorio si no existe
        $dbDir = dirname($this->dbPath);
        if (!file_exists($dbDir)) {
            mkdir($dbDir, 0777, true);
        }

        try {
            // Conectar a SQLite
            $this->connection = new PDO('sqlite:' . $this->dbPath);
            $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->connection->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            
            // Habilitar claves foráneas en SQLite
            $this->connection->exec('PRAGMA foreign_keys = ON;');
            
            // Inicializar tablas si no existen
            $this->initializeTables();
            
        } catch(PDOException $e) {
            die("Error de conexión a la base de datos: " . $e->getMessage());
        }
    }

    /**
     * Obtener instancia única de la base de datos (Singleton)
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Obtener conexión PDO
     */
    public function getConnection() {
        return $this->connection;
    }

    /**
     * Inicializar tablas de la base de datos
     */
    private function initializeTables() {
        // Tabla de productos
        $this->connection->exec("
            CREATE TABLE IF NOT EXISTS productos (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                codigo VARCHAR(50) UNIQUE NOT NULL,
                nombre VARCHAR(200) NOT NULL,
                descripcion TEXT,
                precio DECIMAL(10,2) NOT NULL,
                stock INTEGER NOT NULL DEFAULT 0,
                stock_minimo INTEGER DEFAULT 5,
                fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP,
                fecha_actualizacion DATETIME DEFAULT CURRENT_TIMESTAMP
            )
        ");

        // Tabla de facturas
        $this->connection->exec("
            CREATE TABLE IF NOT EXISTS facturas (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                numero_factura VARCHAR(50) UNIQUE NOT NULL,
                cliente_nombre VARCHAR(200),
                cliente_documento VARCHAR(50),
                fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
                subtotal DECIMAL(10,2) NOT NULL DEFAULT 0,
                impuesto DECIMAL(10,2) NOT NULL DEFAULT 0,
                total DECIMAL(10,2) NOT NULL DEFAULT 0,
                estado VARCHAR(20) DEFAULT 'PAGADA'
            )
        ");

        // Tabla de detalles de factura
        $this->connection->exec("
            CREATE TABLE IF NOT EXISTS factura_detalles (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                factura_id INTEGER NOT NULL,
                producto_id INTEGER NOT NULL,
                cantidad INTEGER NOT NULL,
                precio_unitario DECIMAL(10,2) NOT NULL,
                subtotal DECIMAL(10,2) NOT NULL,
                FOREIGN KEY (factura_id) REFERENCES facturas(id) ON DELETE CASCADE,
                FOREIGN KEY (producto_id) REFERENCES productos(id)
            )
        ");

        // Insertar datos de ejemplo si la tabla está vacía
        $stmt = $this->connection->query("SELECT COUNT(*) as count FROM productos");
        $result = $stmt->fetch();
        
        if ($result['count'] == 0) {
            $this->insertSampleData();
        }
    }

    /**
     * Insertar datos de ejemplo
     */
    private function insertSampleData() {
        $productos = [
            ['PROD001', 'Cerveza Pilsen', 'Cerveza rubia 355ml', 2.50, 100, 10],
            ['PROD002', 'Cerveza Cristal', 'Cerveza lager 355ml', 2.30, 150, 10],
            ['PROD003', 'Cerveza Cusqueña', 'Cerveza premium 330ml', 3.50, 80, 10],
            ['PROD004', 'Agua Mineral', 'Agua sin gas 500ml', 1.00, 200, 20],
            ['PROD005', 'Gaseosa Inca Kola', 'Gaseosa 500ml', 1.80, 120, 15]
        ];

        $stmt = $this->connection->prepare("
            INSERT INTO productos (codigo, nombre, descripcion, precio, stock, stock_minimo) 
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        foreach ($productos as $producto) {
            $stmt->execute($producto);
        }
    }

    /**
     * Prevenir clonación
     */
    private function __clone() {}

    /**
     * Prevenir deserialización
     */
    public function __wakeup() {
        throw new Exception("No se puede deserializar un singleton.");
    }
}

// Función helper para obtener la conexión
function getDB() {
    return Database::getInstance()->getConnection();
}
?>
