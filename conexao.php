<?php
// Database connection settings
define('DB_HOST', 'localhost'); // Database host
define('DB_USER', 'root'); // Database user
define('DB_PASS', 'root'); // Database password
define('DB_NAME', 'seven'); // Database name

try {
    // Create connection
    $conexao = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    // Set the PDO error mode to exception
    $conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    // Handle connection error
    echo "Connection failed: " . $e->getMessage();
    exit;
}