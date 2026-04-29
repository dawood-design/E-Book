<?php
require_once 'includes/db_connect.php';
$stmt = $pdo->prepare("UPDATE users SET role = 'Admin' WHERE username = 'dawood' OR email = 'adminmast@ebook.com'");
if ($stmt->execute()) {
    echo "Success: User promoted to Admin.";
} else {
    echo "Failure: Check query or constraints.";
}
?>
