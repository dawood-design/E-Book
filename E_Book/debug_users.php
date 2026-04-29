<?php
require_once 'includes/db_connect.php';
$stmt = $pdo->query("SELECT username, email, role FROM users");
$users = $stmt->fetchAll();
echo "<pre>";
print_r($users);
echo "</pre>";
