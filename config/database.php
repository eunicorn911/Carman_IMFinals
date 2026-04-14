<?php
// Database configuration with security settings
$host = "localhost";
$db = "hotel_system";
$user = "root";
$pass = "";
$charset = "utf8mb4";

// DSN (Data Source Name)
$dsn = "mysql:host=$host;charset=$charset";

try {
    // First, try to connect without selecting a database
    $conn = new PDO($dsn, $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create database if it doesn't exist
    $conn->exec("CREATE DATABASE IF NOT EXISTS $db");
    
    // Select the database
    $conn->exec("USE $db");
    
    // Import the schema
    $schema_file = __DIR__ . '/../hotel_system.sql';
    if (file_exists($schema_file)) {
        $sql = file_get_contents($schema_file);
        // Execute SQL in parts (split by semicolon)
        $statements = array_filter(array_map('trim', explode(';', $sql)), function($s) {
            return !empty($s) && strpos($s, '--') !== 0;
        });
        
        foreach ($statements as $statement) {
            if (!empty(trim($statement))) {
                $conn->exec($statement);
            }
        }
    }
    
} catch(PDOException $e) {
    die("Connection Error: " . $e->getMessage());
}?>