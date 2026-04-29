<?php
/**
 * Global Database & Session Engine v5.0
 * 
 * Logic Overview:
 * 1. Initialize the core session and cart utility functions.
 * 2. Define the global 'BASE_URL' for absolute asset pathing across the store.
 * 3. Atomic Database Provisioning: Connects to MySQL and ensures the 'ebook_db' exists.
 * 4. Schema Integrity Check: Automatically detects missing tables or outdated columns.
 * 5. Self-Healing Initialization: Executes 'init.sql' if the environment is not synced.
 */
require_once __DIR__ . '/cart_logic.php'; // Persistent session and cart logic

// Define the root URL of the project for absolute pathing
// Adjust this if your local XAMPP folder structure is different
define('BASE_URL', '/E_Book/');

$host = '127.0.0.1';
$db   = 'ebook_db';
$user = 'root';
$pass = ''; 
$charset = 'utf8mb4';

// Connection DSN (now without the db name initially to ensure we can create it if missing)
$dsn_no_db = "mysql:host=$host;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
    PDO::MYSQL_ATTR_MULTI_STATEMENTS => true, // Essential for running the full init.sql script
];

try {
    // 1. Connect to MySQL host
    $pdo = new PDO($dsn_no_db, $user, $pass, $options);
    
    // 2. Ensure database exists
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `$db`");

    // 3. Check if all required tables exist
    $requiredTables = ['books', 'testimonials', 'contact_messages', 'orders'];
    $tablesInDb = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    
    $missingTables = array_diff($requiredTables, $tablesInDb);

    // Additionally check if 'books' has both new columns: 'language' and 'category'
    $hasRequiredColumns = false;
    if (in_array('books', $tablesInDb)) {
        $columns = $pdo->query("DESCRIBE books")->fetchAll(PDO::FETCH_COLUMN);
        if (in_array('language', $columns) && in_array('category', $columns)) {
            $hasRequiredColumns = true;
        }
    }

    if (!empty($missingTables) || !$hasRequiredColumns) {
        // Logic: Tables are missing or outdated. 
        // We must ensure 'books' is dropped so CREATE TABLE in init.sql can apply the new schema.
        if (!$hasRequiredColumns) {
            $pdo->exec("DROP TABLE IF EXISTS books");
        }
        
        $sqlPath = __DIR__ . '/../database/init.sql';
        if (file_exists($sqlPath)) {
            $sql = file_get_contents($sqlPath);
            // Execute the full initialization script
            $pdo->exec($sql);
        }
    }

} catch (\PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
