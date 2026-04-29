<?php
/**
 * Cinematic Author - Massive Luxury Overhaul v8.0
 * 
 * Logic Overview:
 * 1. Initialize the global environment and include the premium visual shell.
 * 2. Visual Component: Renders a high-end profile for the 'Lead Archivist'.
 * 3. Branding Logic: Uses the 'Royal Gold' theme to maintain enterprise aesthetics.
 * 4. Social Integration: Features interactive links for visionary outreach.
 */
require_once 'includes/db_connect.php'; // Database and session engine
require_once 'includes/header.php';     // Visual shell
?>

<section class="section-padding" style="background: radial-gradient(circle at 80% 20%, #0a0a0c 0%, #050505 100%); min-height: 100vh; padding-top: 150px; overflow: hidden;">
    
    <div class="container" style="position: relative; z-index: 1;">
        <div class="lux-title fade-up active" style="text-align: left; margin-bottom: 80px;">
            <p style="color: var(--gold); letter-spacing: 5px; font-size: 0.75rem; margin-bottom: 15px;">THE VISIONARY</p>
            <h2 style="font-size: 3.5rem;">Behind the <span style="color: var(--gold); font-style: italic;">Archive.</span></h2>
            <div class="gold-bar" style="margin-left: 0; margin-top: 20px;"></div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; align-items: center; gap: 100px;">
            
            <!-- Luxury Portrait -->
            <div class="fade-left active" style="position: relative; display: flex; justify-content: center; align-items: center;">
                <div class="glass-card" style="padding: 15px; border-radius: 40px; border-color: var(--gold);">
                    <img src="assets/images/author_profile.png" 
                         alt="Lead Archivist" 
                         class="float-book"
                         style="width: 400px; border-radius: 30px; box-shadow: 0 40px 80px rgba(0,0,0,0.8); border: 1px solid var(--glass-border);">
                </div>
            </div>
            
            <!-- Elegant Biography -->
            <div class="hero-text fade-up active">
                <h3 style="font-family: var(--font-serif); font-size: 3.5rem; color: var(--ivory); margin-bottom: 10px;">Ayesha Malik</h3>
                <p style="color: var(--gold); font-weight: 800; margin-bottom: 35px; text-transform: uppercase; letter-spacing: 6px; font-size: 0.85rem;">Lead Archivist & Founder</p>
                
                <div class="glass-card" style="padding: 45px; border-radius: 30px; margin-bottom: 50px; background: rgba(255,255,255,0.02);">
                    <p style="color: var(--text-dim); line-height: 2.2; font-size: 1.15rem; font-weight: 300;">
                        Founder of <span style="color: var(--gold); font-weight: 800;">E-Book.</span> Ayesha spent two decades in the shadowed corners of national libraries before building this digital vault. Her mission: to restore the tactile majesty of ancient masterpieces for the high-end collector of tomorrow.
                    </p>
                </div>
                
                <div style="display: flex; gap: 20px; align-items: center;">
                    <a href="contact.php" class="btn-gold" style="padding: 20px 40px; border-radius: 50px;"><i class="fab fa-twitter"></i> &nbsp; Follow the Journey</a>
                    <div style="display: flex; gap: 20px; align-items: center; margin-left: 20px; border-left: 1px solid var(--glass-border); padding-left: 20px;">
                        <a href="#" style="color: var(--text-dim); font-size: 1.5rem; transition: var(--transition-royal);" onmouseover="this.style.color='var(--gold)';" onmouseout="this.style.color='var(--text-dim)';"><i class="fab fa-linkedin"></i></a>
                        <a href="#" style="color: var(--text-dim); font-size: 1.5rem; transition: var(--transition-royal);" onmouseover="this.style.color='var(--gold)';" onmouseout="this.style.color='var(--text-dim)';"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</section>

<?php require_once 'includes/footer.php'; ?>
