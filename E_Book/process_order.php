<?php
/**
 * Cinematic Order Processing Engine - Enterprise Transaction v8.5
 * 
 * Logic Overview:
 * 1. Validate 'Acquisition Commitment' (POST) and verify 'Vault Cart' is not empty.
 * 2. Sanitize and initialize customer profile data for the order header.
 * 3. Atomic Transaction Management: Use Begin/Commit to ensure database integrity.
 * 4. Relational Persistence: Record high-level order and granular line items (order_items).
 * 5. Flush acquisition session (Cart Clear) and route to 'Cinematic Success' portal.
 */
require_once 'includes/db_connect.php'; // High-performance database bridge

// LOGIC: Verify the integrity of the request and existence of items in the cart
if ($_SERVER["REQUEST_METHOD"] == "POST" && getCartCount() > 0) {
    
    // Sanitize identity and investment data
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $address = $_POST['address'] ?? '';
    $total = getCartTotal();

    // STEP 1: Basic validation - ensure identity records are present
    if (!empty($name) && !empty($email)) {
        try {
            // STEP 2: Initiate Atomic Transaction to prevent partial order records
            $pdo->beginTransaction();

            // STEP 3: Persist Order Header (High-level transaction summary)
            $sql = "INSERT INTO orders (customer_name, customer_email, shipping_address, total_amount, status) VALUES (?, ?, ?, ?, 'Pending')";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$name, $email, $address, $total]);
            
            // Retrieve generated primary key for relational linking
            $order_id = $pdo->lastInsertId();

            // STEP 4: Relational Persistence - Record each book in the 'order_items' table
            $item_sql = "INSERT INTO order_items (order_id, book_id, price, quantity) VALUES (?, ?, ?, ?)";
            $item_stmt = $pdo->prepare($item_sql);

            // LOGIC: Iterate through the acquisition session and link each masterpiece to the order ID
            foreach ($_SESSION['cart'] as $item) {
                $item_stmt->execute([
                    $order_id,
                    $item['id'],
                    $item['price'],
                    $item['quantity'] ?? 1 // Quantities default to 1 for digital assets
                ]);
            }

            // STEP 5: Finalization - Commit all relational data to the vault
            $pdo->commit();

            // STEP 6: Session Cleanup - Flush the acquisition cart after successful commitment
            $_SESSION['cart'] = [];
            
            // SUCCESS: Route to visual confirmation portal with order reference
            header("Location: success.php?order_id=" . $order_id);
            exit;

        } catch (PDOException $e) {
            // FAILURE RECOVERY: Roll back all partial inserts to maintain data integrity
            $pdo->rollBack();
            // Log security or database exceptions (simplified for demonstration)
            die("Transaction Breach Encountered: " . $e->getMessage());
        }
    } else {
        // VALIDATION FAILURE: Redirect back with error identity
        header("Location: checkout.php?error=empty_fields");
        exit;
    }
} else {
    // UNAUTHORIZED ACCESS: Redirect to repository
    header("Location: collection.php");
    exit;
}
?>
