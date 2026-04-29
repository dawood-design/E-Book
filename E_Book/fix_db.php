<?php
$host = '127.0.0.1';
$db   = 'ebook_db';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

try {
    $pdo->exec("ALTER TABLE users ADD COLUMN role ENUM('User', 'Admin') DEFAULT 'User'");
    echo "Added role column\n";
} catch (Exception $e) {
    echo "Error adding column: " . $e->getMessage() . "\n";
}
