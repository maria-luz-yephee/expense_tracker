<?php
// Database configuration
$host = 'localhost';
$port = '5432';
$dbname = 'expense-tracker'; // Change this to your database name
$user = 'postgres'; // Change this to your PostgreSQL username
$password = 'maria'; // Change this to your PostgreSQL password
$schema = 'tracker';

try {
    $dsn = "pgsql:host=$host;port=$port;dbname=$dbname;options='--search_path=$schema'";
    $pdo = new PDO($dsn, $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    // Set schema
    $pdo->exec("SET search_path TO $schema");
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>