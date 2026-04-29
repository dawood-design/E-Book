<?php
/**
 * Admin Dashboard - Enterprise Command Center v6.0
 * 
 * Logic Overview:
 * 1. Authorization: Redirect non-administrative identities to the login gateway.
 * 2. Analytics Engine: Aggregate high-level statistics (Total Books, Orders, Revenue) 
 *    using optimized SQL aggregate functions.
 * 3. Navigation Logic: Provides centralized access to Archive and Order management modules.
 * 4. Error Handling: Gracefully catches data sync failures to prevent dashboard crashes.
 */
require_once '../includes/db_connect.php'; // Persistent link bridge
require_once '../includes/admin_check.php'; // High-security authorization check
require_once '../includes/header.php';      // Visual shell

// LOGIC: Execute analytics aggregation
try {
    // Count the total number of masterpieces in the vault
    $totalBooks = $pdo->query("SELECT COUNT(*) FROM books")->fetchColumn();
    
    // Count all historical acquisitions
    $totalOrders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
    
    // Aggregate total investment revenue from completed transactions
    $totalRevenue = $pdo->query("SELECT SUM(total_amount) FROM orders WHERE status = 'Completed'")->fetchColumn() ?? 0;
    
    // Monitor pending verifications for administrative action
    $pendingOrders = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'Pending'")->fetchColumn();

    // Count the total number of registered identities
    $totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
} catch (Exception $e) {
    // SYSTEM RECOVERY: Log sync issues
    $error = "Data sync failed: " . $e->getMessage();
}
?>

<section class="section-padding" style="background: radial-gradient(circle at 10% 10%, #0a0a0c 0%, #050505 100%); min-height: 100vh; padding-top: 150px;">
    <div class="container">
        
        <div class="lux-title fade-up active" style="text-align: left; margin-bottom: 60px;">
            <p style="color: var(--gold); letter-spacing: 5px; font-size: 0.7rem; margin-bottom: 15px; font-weight: 800;">ADMINISTRATIVE CONTROL</p>
            <h2 style="font-size: 3.5rem; font-family: var(--font-serif);">Vault <span style="color: var(--gold); font-style: italic;">Dashboard.</span></h2>
            <div class="gold-bar" style="margin-left: 0; margin-top: 20px;"></div>
        </div>

        <!-- Analytics Grid -->
        <div style="display: grid; grid-template-columns: repeat(5, 1fr); gap: 20px; margin-bottom: 80px;">
            <div class="glass-card fade-up active" style="padding: 40px; border-radius: 30px; text-align: center;">
                <i class="fas fa-book" style="color: var(--gold); font-size: 2rem; margin-bottom: 20px; opacity: 0.8;"></i>
                <h4 style="color: var(--text-dim); font-size: 0.7rem; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 10px;">Total Archive Items</h4>
                <p style="font-size: 2.5rem; color: var(--ivory); font-weight: 300;"><?php echo $totalBooks; ?></p>
            </div>
            <div class="glass-card fade-up active" style="padding: 40px; border-radius: 30px; text-align: center; animation-delay: 0.1s;">
                <i class="fas fa-shopping-cart" style="color: var(--gold); font-size: 2rem; margin-bottom: 20px; opacity: 0.8;"></i>
                <h4 style="color: var(--text-dim); font-size: 0.7rem; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 10px;">Global Acquisitions</h4>
                <p style="font-size: 2.5rem; color: var(--ivory); font-weight: 300;"><?php echo $totalOrders; ?></p>
            </div>
            <div class="glass-card fade-up active" style="padding: 40px; border-radius: 30px; text-align: center; animation-delay: 0.2s;">
                <i class="fas fa-dollar-sign" style="color: var(--gold); font-size: 2rem; margin-bottom: 20px; opacity: 0.8;"></i>
                <h4 style="color: var(--text-dim); font-size: 0.7rem; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 10px;">Total Revenue</h4>
                <p style="font-size: 2.5rem; color: var(--ivory); font-weight: 300;">$<?php echo number_format($totalRevenue, 2); ?></p>
            </div>
            <div class="glass-card fade-up active" style="padding: 40px; border-radius: 30px; text-align: center; animation-delay: 0.3s; border-color: rgba(255, 77, 77, 0.3);">
                <i class="fas fa-clock" style="color: #ff4d4d; font-size: 2rem; margin-bottom: 20px; opacity: 0.8;"></i>
                <h4 style="color: var(--text-dim); font-size: 0.7rem; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 10px;">Pending Verifications</h4>
                <p style="font-size: 2.5rem; color: #ff4d4d; font-weight: 300;"><?php echo $pendingOrders; ?></p>
            </div>
            <div class="glass-card fade-up active" style="padding: 40px; border-radius: 30px; text-align: center; animation-delay: 0.4s;">
                <i class="fas fa-users" style="color: var(--gold); font-size: 2rem; margin-bottom: 20px; opacity: 0.8;"></i>
                <h4 style="color: var(--text-dim); font-size: 0.7rem; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 10px;">Registered Identities</h4>
                <p style="font-size: 2.5rem; color: var(--ivory); font-weight: 300;"><?php echo $totalUsers; ?></p>
            </div>
        </div>

        <!-- Quick Management Actions -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px;">
            <a href="manage_books.php" style="text-decoration: none;">
                <div class="glass-card fade-up active" style="padding: 60px; border-radius: 40px; display: flex; align-items: center; gap: 40px; border-color: var(--gold-glow);">
                    <div style="width: 80px; height: 80px; background: var(--gold); border-radius: 20px; display: flex; align-items: center; justify-content: center; box-shadow: 0 0 30px var(--gold-glow);">
                        <i class="fas fa-edit" style="color: var(--midnight); font-size: 2rem;"></i>
                    </div>
                    <div>
                        <h3 style="font-size: 1.8rem; margin-bottom: 10px; font-family: var(--font-serif);">Archive Management</h3>
                        <p style="color: var(--text-dim); line-height: 1.6;">Update titles, prices, and categories in the master library.</p>
                    </div>
                </div>
            </a>
            
            <a href="manage_orders.php" style="text-decoration: none;">
                <div class="glass-card fade-up active" style="padding: 60px; border-radius: 40px; display: flex; align-items: center; gap: 40px;">
                    <div style="width: 80px; height: 80px; background: var(--ivory); border-radius: 20px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-receipt" style="color: var(--midnight); font-size: 2rem;"></i>
                    </div>
                    <div>
                        <h3 style="font-size: 1.8rem; margin-bottom: 10px; font-family: var(--font-serif);">Order Surveillance</h3>
                        <p style="color: var(--text-dim); line-height: 1.6;">Monitor global transactions and delivery statuses.</p>
                    </div>
                </div>
            </a>

            <a href="manage_users.php" style="text-decoration: none;">
                <div class="glass-card fade-up active" style="padding: 60px; border-radius: 40px; display: flex; align-items: center; gap: 40px; border-color: var(--glass-border);">
                    <div style="width: 80px; height: 80px; background: #3b82f6; border-radius: 20px; display: flex; align-items: center; justify-content: center; box-shadow: 0 0 30px rgba(59, 130, 246, 0.3);">
                        <i class="fas fa-users-cog" style="color: white; font-size: 2rem;"></i>
                    </div>
                    <div>
                        <h3 style="font-size: 1.8rem; margin-bottom: 10px; font-family: var(--font-serif);">Identity Registry</h3>
                        <p style="color: var(--text-dim); line-height: 1.6;">Manage all registered citizens and their administrative permissions.</p>
                    </div>
                </div>
            </a>
        </div>

    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
