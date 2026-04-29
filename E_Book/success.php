<?php
/**
 * Cinematic Success - Massive Luxury Overhaul v8.0
 * 
 * Logic Overview:
 * 1. Capture the unique 'Order Identity' (order_id) from the URL response.
 * 2. Visual Experience: Renders a high-fidelity reward screen with cinematic checkmark animations.
 * 3. Navigation: Provides clear pathways for the user to return to the 'Vault Library' or the 'Gateway Home'.
 * 4. Post-Transaction: Confirms completion of the digital acquisition process.
 */
require_once 'includes/db_connect.php'; // Persistent link bridge
require_once 'includes/header.php';     // Visual shell and helper functions

// LOGIC: Capture the order reference; fallback to a random ID for demonstration if missing
$order_id = $_GET['order_id'] ?? rand(1000, 9999);
?>

<section class="section-padding" style="background: radial-gradient(circle at 50% 50%, #0a0a0c 0%, #050505 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding-top: 150px;">
    
    <div class="container" style="max-width: 800px; text-align: center;">
        
        <div class="fade-up active">
            <!-- Animated Royal Checkmark -->
            <div class="glow-effect" style="width: 140px; height: 140px; background: var(--gold); color: var(--midnight); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 50px; font-size: 4rem; box-shadow: 0 0 40px var(--gold-glow);">
                <i class="fas fa-check"></i>
            </div>
            
            <p style="color: var(--gold); letter-spacing: 5px; font-size: 0.8rem; margin-bottom: 20px; font-weight: 800;">ACQUISITION COMPLETE</p>
            <h1 style="font-family: var(--font-serif); font-size: 4.5rem; line-height: 0.95; margin-bottom: 30px;">
                Welcome to the <br> <span style="color: var(--gold); font-style: italic;">Select Elite.</span>
            </h1>
            
            <div class="glass-card" style="max-width: 600px; margin: 0 auto 60px; padding: 40px; border-radius: 35px; border-color: var(--gold); border-width: 2px;">
                <p style="color: var(--text-dim); font-size: 1.1rem; line-height: 1.8; margin-bottom: 40px;">
                    Your digital masterpieces have been prepared. An encrypted vault link has been dispatched to your global email address.
                </p>
                
                <div style="background: rgba(255,255,255,0.02); padding: 25px; border-radius: 20px; display: inline-block;">
                    <p style="font-size: 0.7rem; color: var(--gold); text-transform: uppercase; letter-spacing: 3px; margin-bottom: 10px; font-weight: 800;">ARCHIVE RECEIPT</p>
                    <p style="font-family: var(--font-serif); font-size: 2rem; color: var(--ivory);">#PB-<?php echo htmlspecialchars($order_id); ?></p>
                </div>
            </div>
            
            <div style="display: flex; gap: 20px; justify-content: center;">
                <a href="collection.php" class="btn-gold" style="padding: 20px 40px; border-radius: 50px;">Continue to Library</a>
                <a href="index.php" class="btn-outline" style="padding: 20px 40px; border-radius: 50px; border-color: var(--glass-border);">Back to Gateway</a>
            </div>
        </div>

    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
