<?php
/**
 * Cinematic Order History - Massive Luxury Overhaul v8.0
 * 
 * Logic Overview:
 * 1. Identity Verification: Ensure the user's session is active before granting access to the vault history.
 * 2. Data Retrieval: Query the 'orders' table specifically for records matching the user's registered email.
 * 3. chronological Display: Sort findings by 'created_at' to show recent acquisitions at the top.
 * 4. Premium Visualization: Render a high-contrast glass table reflecting the user's portfolio.
 */
require_once 'includes/db_connect.php'; // High-security database bridge
require_once 'includes/header.php';     // Universal navigation shell

// LOGIC: Security enforcement - Redirect to login gateway if identity is not verified
if (!isset($_SESSION['user_email'])) {
    header("Location: login.php");
    exit();
}

// LOGIC: Portfolio Retrieval logic
$email = $_SESSION['user_email'];

// LOGIC: Handle Order Cancellation
if (isset($_POST['cancel_order_id'])) {
    $cancel_id = $_POST['cancel_order_id'];
    // Verification: Ensure the order belongs to this user and is still 'Pending'
    $stmt = $pdo->prepare("UPDATE orders SET status = 'Cancelled' WHERE id = ? AND customer_email = ? AND status = 'Pending'");
    if ($stmt->execute([$cancel_id, $email])) {
        $cancel_success = "Acquisition #PB-$cancel_id has been successfully terminated.";
    } else {
        $cancel_error = "Termination failed. Order may have already been processed.";
    }
}

$stmt = $pdo->prepare("SELECT * FROM orders WHERE customer_email = ? ORDER BY created_at DESC");
$stmt->execute([$email]);
$orders = $stmt->fetchAll();
?>

<section class="section-padding" style="background: radial-gradient(circle at 10% 10%, #0a0a0c 0%, #050505 100%); min-height: 100vh; padding-top: 150px;">
    <div class="container">
        
        <div class="lux-title fade-up active" style="text-align: left; margin-bottom: 60px;">
            <p style="color: var(--gold); letter-spacing: 5px; font-size: 0.75rem; margin-bottom: 15px;">ACQUISITION HISTORY</p>
            <h2 style="font-size: 3.5rem;">Vault <span style="color: var(--gold); font-style: italic;">Orders.</span></h2>
            <div class="gold-bar" style="margin-left: 0; margin-top: 20px;"></div>
        </div>

        <?php if (isset($cancel_success)): ?>
            <div class="glass-card fade-up active" style="padding: 20px; border-color: var(--gold); margin-bottom: 30px; text-align: center;">
                <p style="color: var(--gold); font-weight: 700;"><?php echo $cancel_success; ?></p>
            </div>
        <?php endif; ?>

        <?php if (isset($cancel_error)): ?>
            <div class="glass-card fade-up active" style="padding: 20px; border-color: #ff4d4d; margin-bottom: 30px; text-align: center;">
                <p style="color: #ff4d4d; font-weight: 700;"><?php echo $cancel_error; ?></p>
            </div>
        <?php endif; ?>

        <div class="fade-up active">
            <?php if (empty($orders)): ?>
                <div class="glass-card" style="text-align: center; padding: 120px; border-radius: 40px; border-style: dashed;">
                    <i class="fas fa-history" style="font-size: 4rem; color: var(--gold); opacity: 0.3; margin-bottom: 30px;"></i>
                    <h3 style="font-family: var(--font-serif); font-size: 2rem; margin-bottom: 15px;">No History Found.</h3>
                    <p style="color: var(--text-dim); max-width: 400px; margin: 0 auto; margin-bottom: 40px;">You haven't initialized any acquisitions yet. The library vault is waiting for your selection.</p>
                    <a href="collection.php" class="btn-gold">Explore Collection</a>
                </div>
            <?php else: ?>
                <div class="glass-card" style="padding: 0; overflow: hidden; border-radius: 30px;">
                    <table style="width: 100%; border-collapse: collapse; color: var(--ivory);">
                        <thead style="background: rgba(255,255,255,0.03); border-bottom: 1px solid var(--glass-border);">
                            <tr>
                                <th style="padding: 30px 40px; text-align: left; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 2px;">Order Identity</th>
                                <th style="padding: 30px 40px; text-align: left; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 2px;">Timestamp</th>
                                <th style="padding: 30px 40px; text-align: left; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 2px;">Total Investment</th>
                                <th style="padding: 30px 40px; text-align: left; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 2px;">Status</th>
                                <th style="padding: 30px 40px; text-align: left; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 2px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $order): ?>
                                <tr style="border-bottom: 1px solid var(--glass-border); transition: var(--transition-royal);">
                                    <td style="padding: 35px 40px;">
                                        <div style="display: flex; align-items: center; gap: 15px;">
                                            <div style="background: var(--gold); color: var(--midnight); padding: 8px 15px; border-radius: 8px; font-weight: 800; font-size: 0.8rem;">
                                                #PB-<?php echo $order['id']; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="padding: 35px 40px; color: var(--text-dim); font-size: 0.9rem;">
                                        <?php echo date('M j, Y | H:i', strtotime($order['created_at'])); ?>
                                    </td>
                                    <td style="padding: 35px 40px;">
                                        <p style="color: var(--gold); font-weight: 800; font-size: 1.2rem;">$<?php echo number_format($order['total_amount'], 2); ?></p>
                                    </td>
                                    <td style="padding: 35px 40px;">
                                        <span class="order-status-badge <?php echo strtolower($order['status']); ?>">
                                            <?php echo htmlspecialchars($order['status']); ?>
                                        </span>
                                    </td>
                                    <td style="padding: 35px 40px; display: flex; gap: 10px;">
                                        <a href="success.php?order_id=<?php echo $order['id']; ?>" class="btn-outline" style="padding: 12px 25px; font-size: 0.65rem; border-radius: 12px;">View Details</a>
                                        
                                        <?php if ($order['status'] == 'Pending'): ?>
                                            <form method="POST" style="display:inline;">
                                                <input type="hidden" name="cancel_order_id" value="<?php echo $order['id']; ?>">
                                                <button type="submit" class="btn-outline" 
                                                        style="padding: 12px 25px; font-size: 0.65rem; border-radius: 12px; color: #ff4d4d; border-color: rgba(255, 77, 77, 0.3); background: transparent; cursor: pointer;"
                                                        onclick="return confirm('Are you sure you want to terminate this acquisition?')">
                                                    Cancel Order
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
