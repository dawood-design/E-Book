<?php
/**
 * Cinematic Cart - Massive Luxury Overhaul v8.0
 * 
 * Logic Overview:
 * 1. Initialize the shopping session by retrieving the 'cart' array.
 * 2. Calculate the 'Investment Total' using the global cart utility function.
 * 3. Render a premium review interface for selected masterpieces.
 * 4. Provide secure pathways to 'Acquisition Completion' (Checkout).
 */
require_once 'includes/db_connect.php'; // Database and session engine
require_once 'includes/header.php';     // Visual shell and helper functions

// LOGIC: Retrieve the current selection from the high-security session
$cart = $_SESSION['cart'] ?? [];

// LOGIC: Calculate the aggregated total of all selected books
$total = getCartTotal(); 
?>

<section class="section-padding" style="background: radial-gradient(circle at 10% 10%, #0a0a0c 0%, #050505 100%); min-height: 100vh; padding-top: 150px;">
    <div class="container">
        
        <div class="lux-title fade-up active" style="text-align: left; margin-bottom: 60px;">
            <p style="color: var(--gold); letter-spacing: 5px; font-size: 0.75rem; margin-bottom: 15px;">SHOPPING ARCHIVE</p>
            <h2 style="font-size: 3.5rem;">Review <span style="color: var(--gold); font-style: italic;">Selection.</span></h2>
            <div class="gold-bar" style="margin-left: 0; margin-top: 20px;"></div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 380px; gap: 60px;">
            
            <!-- Left: Glass Cart Items -->
            <div class="fade-up active">
                <?php if (empty($cart)): ?>
                    <div class="glass-card" style="text-align: center; padding: 100px; border-radius: 40px; border-style: dashed;">
                        <i class="fas fa-shopping-basket" style="font-size: 3rem; color: var(--gold); opacity: 0.3; margin-bottom: 30px;"></i>
                        <h3 style="font-family: var(--font-serif); font-size: 1.8rem; margin-bottom: 30px;">Your archive is empty.</h3>
                        <a href="collection.php" class="btn-gold">Explore 50+ Titles</a>
                    </div>
                <?php else: ?>
                    <div class="glass-card" style="padding: 0; overflow: hidden; border-radius: 30px;">
                        <table style="width: 100%; border-collapse: collapse; color: var(--ivory);">
                            <thead style="background: rgba(255,255,255,0.03); border-bottom: 1px solid var(--glass-border);">
                                <tr>
                                    <th style="padding: 25px 40px; text-align: left; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 2px;">Masterpiece</th>
                                    <th style="padding: 25px 40px; text-align: left; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 2px;">Investment</th>
                                    <th style="padding: 25px 40px; text-align: left; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 2px;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cart as $index => $item): ?>
                                    <tr style="border-bottom: 1px solid var(--glass-border); transition: var(--transition-royal);">
                                        <td style="padding: 30px 40px;">
                                            <div style="display: flex; align-items: center; gap: 20px;">
                                                <div class="glass-card" style="padding: 5px; border-radius: 8px; border-color: var(--glass-border);">
                                                    <div style="width: 50px; height: 70px; background: #222; border-radius: 4px; display: flex; align-items: center; justify-content: center;">
                                                        <i class="fas fa-book" style="color: var(--gold); font-size: 1.2rem;"></i>
                                                    </div>
                                                </div>
                                                <div>
                                                    <p style="font-weight: 800; font-size: 1.1rem; margin-bottom: 5px;"><?php echo htmlspecialchars($item['title']); ?></p>
                                                    <p style="font-size: 0.7rem; color: var(--text-dim); text-transform: uppercase; letter-spacing: 1px;">Original Edition</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td style="padding: 30px 40px;">
                                            <p style="color: var(--gold); font-weight: 800; font-size: 1.2rem;">$<?php echo number_format($item['price'], 2); ?></p>
                                        </td>
                                        <td style="padding: 30px 40px;">
                                            <a href="remove_from_cart.php?index=<?php echo $index; ?>" 
                                               style="color: var(--text-dim); text-decoration: none; font-size: 0.8rem; transition: color 0.3s;"
                                               onmouseover="this.style.color='var(--gold)';"
                                               onmouseout="this.style.color='var(--text-dim)';">
                                                <i class="fas fa-minus-circle" style="margin-right: 8px;"></i> Remove
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Right: Elegant Summary -->
            <div class="fade-up active">
                <div class="glass-card" style="padding: 45px; border-radius: 40px; border-color: var(--gold); border-width: 2px;">
                    <h3 style="font-family: var(--font-serif); font-size: 1.8rem; margin-bottom: 35px; color: var(--gold);">ARCHIVE TOTAL</h3>
                    
                    <div style="display: flex; justify-content: space-between; margin-bottom: 20px;">
                        <p style="color: var(--text-dim);">Selected Items (<?php echo count($cart); ?>)</p>
                        <p style="font-weight: 600;">$<?php echo number_format($total, 2); ?></p>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 30px; padding-bottom: 20px; border-bottom: 1px solid var(--glass-border);">
                        <p style="color: var(--text-dim);">Access Fees</p>
                        <p style="color: var(--gold); font-weight: 800;">FREE</p>
                    </div>

                    <div style="display: flex; justify-content: space-between; margin-bottom: 40px;">
                        <p style="font-size: 1.1rem; font-weight: 800;">Final Amount</p>
                        <p style="font-size: 1.8rem; color: var(--gold); font-weight: 800;">$<?php echo number_format($total, 2); ?></p>
                    </div>

                    <?php if (isGuest() && !isset($_SESSION['username'])): ?>
                        <a href="login.php?redirect=checkout.php" class="btn-gold" style="width: 100%; text-align: center; padding: 25px; border-radius: 50px;">Login to Acquire</a>
                        <p style="text-align: center; margin-top: 15px; font-size: 0.75rem; color: var(--text-dim);">An identity is required for checkout.</p>
                    <?php else: ?>
                        <a href="checkout.php" class="btn-gold" style="width: 100%; text-align: center; padding: 25px; border-radius: 50px;">Complete Acquisition</a>
                    <?php endif; ?>
                    
                    <div style="margin-top: 30px; text-align: center;">
                        <p style="font-size: 0.7rem; color: var(--text-dim); letter-spacing: 1px;">
                            <i class="fas fa-lock" style="margin-right: 10px;"></i> SECURE ENCRYPTED CHECKOUT
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
