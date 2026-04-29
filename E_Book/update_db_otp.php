<?php
require_once 'includes/db_connect.php';

try {
    $pdo->exec("ALTER TABLE users ADD COLUMN otp VARCHAR(10) DEFAULT NULL, ADD COLUMN otp_expiry DATETIME DEFAULT NULL");
    echo "Successfully updated database schema with OTP columns.";
} catch (Exception $e) {
    if (strpos($e->getMessage(), "Duplicate column name") !== false) {
        echo "Database already has OTP columns.";
    } else {
        echo "Error: " . $e->getMessage();
    }
}
?>
