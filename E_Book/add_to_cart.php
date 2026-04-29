<?php
/**
 * Vault Acquisition Handler - Cart Addition v3.0
 * 
 * Logic Overview:
 * 1. Capture 'Masterpiece Identity' (ID, Title, Price) from the GET request parameters.
 * 2. Secure Addition: Use the global 'addToCart' utility to update the encrypted session vault.
 * 3. Reactive Routing: Use the HTTP_REFERER to divert the user back to their previous context 
 *    (Library or Details) efficiently.
 * 4. UX Integrity: Triggers the Checkout Modal (UI) by ensuring the request is processed instantly.
 */
require_once 'includes/cart_logic.php'; // Persistent cart maintenance logic

// LOGIC: Capture incoming masterpiece identifiers
$id = $_GET['id'] ?? 0;
$title = $_GET['title'] ?? 'Unknown Archive';
$price = $_GET['price'] ?? 0;

// LOGIC: Core acquisition commitment
if ($id > 0) {
    addToCart($id, $title, $price);
}

// LOGIC: Context-aware redirection back to the user's previous library location
header("Location: " . ($_SERVER['HTTP_REFERER'] ?? 'collection.php'));
exit;
?>
