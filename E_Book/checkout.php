<?php
/**
 * Cinematic Checkout - Massive Luxury Overhaul v8.0
 * 
 * Logic Overview:
 * 1. Calculate the final 'Acquisition Investment' total.
 * 2. Security Check: If the cart is empty, redirect back to the archive to prevent order spoofing.
 * 3. Render a multi-column interface for 'Personal Identity Collection' and 'Order Recap'.
 * 4. Facilitate secure hand-off to the 'Order Processing Engine' (process_order.php).
 */
require_once 'includes/db_connect.php'; // Persistent connection bridge
require_once 'includes/header.php';     // Visual shell and session utilities

// LOGIC: Retrieve the total investment for the final review
$total = getCartTotal();

// LOGIC: Security enforcement - prevent checkout access if no items are selected
if ($total <= 0) {
    header("Location: collection.php");
    exit;
}

// LOGIC: Identity verification - only registered citizens, admins, or identified guests can acquire archives
if (isGuest() && !isset($_SESSION['username'])) {
    header("Location: login.php?redirect=checkout.php&error=guest_restriction");
    exit;
}
?>

<section class="section-padding" style="background: radial-gradient(circle at 90% 90%, #0a0a0c 0%, #050505 100%); min-height: 100vh; padding-top: 150px;">
    <div class="container">
        
        <div class="lux-title fade-up active" style="text-align: left; margin-bottom: 60px;">
            <p style="color: var(--gold); letter-spacing: 5px; font-size: 0.75rem; margin-bottom: 15px;">FINAL STEP</p>
            <h2 style="font-size: 3.5rem;">Archive <span style="color: var(--gold); font-style: italic;">Acquisition.</span></h2>
            <div class="gold-bar" style="margin-left: 0; margin-top: 20px;"></div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 450px; gap: 80px; align-items: start;">
            
            <!-- Left: Premium Acquisition Form -->
            <div class="fade-up active">
                <div class="glass-card" style="padding: 60px; border-radius: 40px;">
                    <form action="process_order.php" method="POST">
                        <input type="hidden" name="total" value="<?php echo $total; ?>">
                        
                        <div style="margin-bottom: 40px;">
                            <label style="display: block; color: var(--gold); font-size: 0.7rem; text-transform: uppercase; letter-spacing: 3px; font-weight: 800; margin-bottom: 15px;">Full Name</label>
                            <input type="text" name="name" required placeholder="Ex. Walter Isaacson" 
                                   value="<?php echo htmlspecialchars($_SESSION['username'] ?? ''); ?>"
                                   style="width: 100%; background: transparent; border: none; border-bottom: 1px solid var(--glass-border); padding: 15px 0; color: var(--ivory); font-size: 1.1rem; outline: none; transition: var(--transition-royal);"
                                   onfocus="this.style.borderBottomColor='var(--gold)';"
                                   onblur="this.style.borderBottomColor='var(--glass-border)';">
                        </div>

                        <div style="margin-bottom: 40px;">
                            <label style="display: block; color: var(--gold); font-size: 0.7rem; text-transform: uppercase; letter-spacing: 3px; font-weight: 800; margin-bottom: 15px;">Email Address</label>
                            <input type="email" name="email" required placeholder="contact@archives.com" 
                                   value="<?php echo htmlspecialchars($_SESSION['user_email'] ?? ''); ?>"
                                   style="width: 100%; background: transparent; border: none; border-bottom: 1px solid var(--glass-border); padding: 15px 0; color: var(--ivory); font-size: 1.1rem; outline: none; transition: var(--transition-royal);"
                                   onfocus="this.style.borderBottomColor='var(--gold)';"
                                   onblur="this.style.borderBottomColor='var(--glass-border)';">
                        </div>

                        <div style="margin-bottom: 60px;">
                            <label style="display: block; color: var(--gold); font-size: 0.7rem; text-transform: uppercase; letter-spacing: 3px; font-weight: 800; margin-bottom: 15px;">Shipping Archive Address</label>
                            <textarea name="address" required placeholder="Where should we deliver your premium selection?"
                                      style="width: 100%; background: transparent; border: none; border-bottom: 1px solid var(--glass-border); padding: 15px 0; color: var(--ivory); font-size: 1.1rem; outline: none; min-height: 100px; resize: none; transition: var(--transition-royal);"
                                      onfocus="this.style.borderBottomColor='var(--gold)';"
                                      onblur="this.style.borderBottomColor='var(--glass-border)';"></textarea>
                        </div>

                        <button type="submit" class="btn-gold" style="width: 100%; padding: 25px; border-radius: 50px; cursor: pointer; text-align: center;">Confirm & Secure Archive</button>
                    </form>
                </div>
            </div>

            <!-- Right: Order Summary Recall -->
            <div class="fade-up active">
                <div class="glass-card" style="padding: 50px; border-radius: 40px; background: rgba(255,255,255,0.01);">
                    <h4 style="font-family: var(--font-serif); font-size: 1.5rem; margin-bottom: 30px; color: var(--gold);">ARCHIVE RECAP</h4>
                    
                    <div style="max-height: 300px; overflow-y: auto; padding-right: 15px; margin-bottom: 30px;">
                        <?php foreach ($_SESSION['cart'] as $item): ?>
                            <div style="display: flex; justify-content: space-between; margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid var(--glass-border);">
                                <p style="font-size: 0.9rem; font-weight: 600;"><?php echo htmlspecialchars($item['title']); ?></p>
                                <p style="color: var(--gold); font-weight: 800;">$<?php echo number_format($item['price'], 2); ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div style="text-align: center; padding-top: 30px; border-top: 1px solid var(--gold);">
                        <p style="font-size: 0.8rem; color: var(--text-dim); margin-bottom: 10px;">Total Investment</p>
                        <p style="font-size: 3rem; color: var(--ivory); font-weight: 800; line-height: 1;">$<?php echo number_format($total, 2); ?></p>
                    </div>

                    <div style="margin-top: 40px; text-align: center; padding: 20px; background: rgba(255,255,255,0.02); border-radius: 20px;">
                        <i class="fas fa-lock" style="color: var(--gold); margin-bottom: 10px; font-size: 1.5rem;"></i>
                        <p style="font-size: 0.65rem; color: var(--text-dim); letter-spacing: 1px;">256-BIT ENCRYPTION • VERIFIED MERCHANT</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
