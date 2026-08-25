<?php
// config/database.php
$db_file = __DIR__ . '/../database/database.sqlite';

try {
    $pdo = new PDO("sqlite:" . $db_file);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    // Create tables if they don't exist
    $schema = file_get_contents(__DIR__ . '/../database/schema.sqlite.sql');
    $pdo->exec($schema);
} catch (PDOException $e) {
    die("Database Connection failed: " . $e->getMessage());
}
?>
