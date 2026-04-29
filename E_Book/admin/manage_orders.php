<?php
/**
 * Global Order Surveillance - Admin Command v2.0
 * 
 * Logic Overview:
 * 1. Authorization: Ensure only verified Administrative identities can access the surveillance ledger.
 * 2. Status Mutation: Handle 'Pending', 'Completed', or 'Cancelled' status shifts via the Update POST.
 * 3. Relational Aggregate Query: 
 *    - Fetches order headers (customer name, email, address, total).
 *    - Left Joins 'order_items' to calculate quantity counts per transaction.
 *    - Groups results by 'order_id' to present a cohesive ledger row.
 * 4. Deep-Dive Retrieval: For each order, an embedded query fetches granular book details (Title, Author, Price).
 */
require_once '../includes/db_connect.php'; // Persistent link bridge
require_once '../includes/admin_check.php'; // High-security authorization utility
require_once '../includes/header.php';      // Visual shell

// LOGIC: Process 'Status Transition' requests
$message = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $orderId = (int)$_POST['order_id'];
    $newStatus = $_POST['status'];
    try {
        // STEP 1: Securely update the order status in the database vault
        $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->execute([$newStatus, $orderId]);
        $message = "Order #$orderId has been successfully updated to $newStatus.";
    } catch (Exception $e) {
        // FAILURE RECOVERY: Handle database exceptions
        $message = "Surveillance error: " . $e->getMessage();
    }
}

// LOGIC: Fetch the entire transaction ledger with relational item counts
try {
    $orders = $pdo->query("
        SELECT o.*, COUNT(oi.id) as item_count 
        FROM orders o 
        LEFT JOIN order_items oi ON o.id = oi.order_id 
        GROUP BY o.id 
        ORDER BY o.created_at DESC
    ")->fetchAll();
} catch (Exception $e) {
    // SYSTEM CRITICAL: Halt if surveillance connection fails
    die("Database surveillance failed: " . $e->getMessage());
}
?>

<section class="section-padding" style="background: #050505; min-height: 100vh; padding-top: 150px;">
    <div class="container">
        
        <div class="lux-title fade-up active" style="text-align: left; margin-bottom: 60px;">
            <p style="color: var(--gold); letter-spacing: 5px; font-size: 0.7rem; margin-bottom: 15px; font-weight: 800;">GLOBAL TRANSACTIONS</p>
            <h2 style="font-size: 3.5rem; font-family: var(--font-serif);">Order <span style="color: var(--gold); font-style: italic;">Surveillance.</span></h2>
            <div class="gold-bar" style="margin-left: 0; margin-top: 20px;"></div>
        </div>

        <?php if ($message): ?>
            <div class="glass-card fade-up active" style="padding: 20px; text-align: center; border-color: var(--gold); margin-bottom: 40px; border-radius: 15px;">
                <p style="color: var(--gold); font-size: 0.85rem; font-weight: 600;"><?php echo $message; ?></p>
            </div>
        <?php endif; ?>

        <!-- Orders Detailed List -->
        <div style="display: flex; flex-direction: column; gap: 30px;">
            <?php if (empty($orders)): ?>
                <div class="glass-card" style="padding: 60px; text-align: center; color: var(--text-dim); border-radius: 30px;">
                    <i class="fas fa-ghost" style="font-size: 3rem; margin-bottom: 20px; opacity: 0.3;"></i>
                    <p>The transaction ledger is currently silent.</p>
                </div>
            <?php else: ?>
                <?php foreach ($orders as $order): ?>
                    <div class="glass-card fade-up active" style="padding: 40px; border-radius: 40px; border-color: <?php echo $order['status'] == 'Pending' ? 'rgba(255, 77, 77, 0.2)' : 'var(--glass-border)'; ?>">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; padding-bottom: 25px; border-bottom: 1px solid var(--glass-border);">
                            <div>
                                <h3 style="font-size: 1.5rem; color: var(--ivory); font-family: var(--font-serif);">Order #<?php echo $order['id']; ?></h3>
                                <p style="color: var(--text-dim); font-size: 0.7rem; text-transform: uppercase; letter-spacing: 2px; margin-top: 5px;">Initiated on <?php echo date('M d, Y - H:i', strtotime($order['created_at'])); ?></p>
                            </div>
                            <div style="display: flex; align-items: center; gap: 20px;">
                                <form method="POST" style="display: flex; gap: 10px; align-items: center;">
                                    <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                    <select name="status" style="background: rgba(255,255,255,0.05); border: 1px solid var(--glass-border); padding: 8px 15px; border-radius: 10px; color: white; font-size: 0.75rem;">
                                        <option value="Pending" <?php echo $order['status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                        <option value="Completed" <?php echo $order['status'] == 'Completed' ? 'selected' : ''; ?>>Completed</option>
                                        <option value="Cancelled" <?php echo $order['status'] == 'Cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                    </select>
                                    <button type="submit" name="update_status" class="btn-outline" style="padding: 8px 15px; font-size: 0.65rem; border-radius: 10px;">Update</button>
                                </form>
                                <span class="order-status-badge <?php echo strtolower($order['status']); ?>">
                                    <?php echo $order['status']; ?>
                                </span>
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 60px;">
                            <!-- Explorer Details -->
                            <div>
                                <h4 style="color: var(--gold); font-size: 0.65rem; text-transform: uppercase; letter-spacing: 2px; font-weight: 800; margin-bottom: 15px;">Vault Explorer</h4>
                                <p style="color: var(--ivory); font-weight: 600; margin-bottom: 5px;"><?php echo htmlspecialchars($order['customer_name']); ?></p>
                                <p style="color: var(--text-dim); font-size: 0.85rem;"><?php echo htmlspecialchars($order['customer_email']); ?></p>
                            </div>
                            <!-- Selection Details -->
                            <div>
                                <h4 style="color: var(--gold); font-size: 0.65rem; text-transform: uppercase; letter-spacing: 2px; font-weight: 800; margin-bottom: 15px;">Acquisition Content</h4>
                                <p style="color: var(--ivory); font-weight: 600; margin-bottom: 5px;"><?php echo $order['item_count']; ?> Masterpieces Securely Prepared</p>
                                <p style="color: var(--text-dim); font-size: 0.85rem;">Total Value: <span style="color: var(--ivory); font-weight: 800; border-bottom: 1px solid var(--gold);">$<?php echo number_format($order['total_amount'], 2); ?></span></p>
                            </div>
                            <!-- Shipping Details -->
                            <div>
                                <h4 style="color: var(--gold); font-size: 0.65rem; text-transform: uppercase; letter-spacing: 2px; font-weight: 800; margin-bottom: 15px;">Secure Archive Coordinates</h4>
                                <p style="color: var(--text-dim); font-size: 0.85rem; line-height: 1.6;"><?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?></p>
                            </div>
                        </div>

                        <!-- Embedded Item Detail List -->
                        <div style="margin-top: 40px; padding: 25px; background: rgba(0,0,0,0.2); border-radius: 20px; border-left: 3px solid var(--gold);">
                            <?php
                            $stmt = $pdo->prepare("SELECT oi.*, b.title, b.author FROM order_items oi JOIN books b ON oi.book_id = b.id WHERE oi.order_id = ?");
                            $stmt->execute([$order['id']]);
                            $items = $stmt->fetchAll();
                            foreach($items as $idx => $item): ?>
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: <?php echo $idx == count($items)-1 ? '0' : '15px'; ?>;">
                                    <div>
                                        <span style="color: var(--gold); font-weight: 800; margin-right: 10px;"><?php echo $item['quantity']; ?>x</span>
                                        <span style="color: var(--ivory);"><?php echo htmlspecialchars($item['title']); ?></span>
                                        <span style="color: var(--text-dim); font-size: 0.75rem; font-style: italic; margin-left: 10px;">by <?php echo htmlspecialchars($item['author']); ?></span>
                                    </div>
                                    <span style="color: var(--text-dim); font-size: 0.8rem;">$<?php echo number_format($item['price'], 2); ?> each</span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
