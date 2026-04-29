<?php
require_once 'includes/db_connect.php';

$email = 'admin@ebook.com'; // Change this to your email if needed

try {
    $stmt = $pdo->prepare("UPDATE users SET role = 'Admin' WHERE email = ?");
    $stmt->execute([$email]);
    echo "User $email has been promoted to Admin. Please logout and login again.";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
