<?php
/**
 * Cinematic Inventory & Cart Logic Utility v4.0
 * 
 * Logic Overview:
 * 1. Session Initialization: Ensures the PHP session is active across the global site scope.
 * 2. State Management: Maintains the 'Vault Cart' as a persistent array within the session.
 * 3. Atomic Utilities: Provides high-level functions for adding, removing, and calculating 
 *    the total investment of selected masterpieces.
 */
session_start();

// LOGIC: Global 'Cart Vault' initialization
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

/**
 * Adds a masterpiece to the current acquisition session
 * 
 * Logic:
 * 1. Checks if the item ID already exists in the active session.
 * 2. If it does, increments the quantity to prevent duplicate rows.
 * 3. If it doesn't, pushes a new masterpiece record into the cart array.
 */
function addToCart($id, $title, $price) {
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['id'] == $id) {
            $item['quantity']++;
            return;
        }
    }
    
    $_SESSION['cart'][] = [
        'id' => $id,
        'title' => $title,
        'price' => $price,
        'quantity' => 1
    ];
}

/**
 * Removes a masterpiece from the acquisition session
 * 
 * Logic:
 * 1. Locates the item by unique ID in the cart array.
 * 2. Unsets the record to flush it from the session.
 * 3. Re-indexes the array to maintain sequential integrity.
 */
function removeFromCart($id) {
    foreach ($_SESSION['cart'] as $key => $item) {
        if ($item['id'] == $id) {
            unset($_SESSION['cart'][$key]);
            $_SESSION['cart'] = array_values($_SESSION['cart']); 
            return;
        }
    }
}

/**
 * Calculates the total volume of selected items
 * 
 * Logic:
 * 1. Iterates through the cart and aggregates individual item quantities.
 */
function getCartCount() {
    $count = 0;
    foreach ($_SESSION['cart'] as $item) {
        $count += $item['quantity'];
    }
    return $count;
}

/**
 * Calculates the total aggregate investment (Price * Quantity)
 * 
 * Logic:
 * 1. Iterates through the cart and performs precision multiplication.
 * 2. Returns the final sum of the entire cart selection.
 */
function getCartTotal() {
    $total = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total += ($item['price'] * $item['quantity']);
    }
    return $total;
}
?>
