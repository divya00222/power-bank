<?php
// config/database.php

// Database Configuration
define('DB_DRIVER', 'sqlite'); // Change to 'mysql' in production

// MySQL Settings (used only if DB_DRIVER is 'mysql')
define('DB_HOST', 'localhost');
define('DB_NAME', 'powerearn_db');
define('DB_USER', 'root');
define('DB_PASS', '');

try {
    if (DB_DRIVER === 'mysql') {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        $pdo = new PDO($dsn, DB_USER, DB_PASS);
    } else {
        $db_file = __DIR__ . '/../database/database.sqlite';
        $pdo = new PDO("sqlite:" . $db_file);
        
        // Auto-migrate SQLite if it exists
        if (file_exists($db_file)) {
            $schema = file_get_contents(__DIR__ . '/../database/schema.sqlite.sql');
            $pdo->exec($schema);
        }
    }
    
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false); // For security
    
} catch (PDOException $e) {
    if (DB_DRIVER === 'mysql') {
        die("Database Connection failed. Please check your MySQL credentials in config/database.php. Error: " . $e->getMessage());
    } else {
        die("Database Connection failed: " . $e->getMessage());
    }
}
?>
