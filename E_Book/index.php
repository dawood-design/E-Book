<?php
/**
 * Cinematic Home - Massive Luxury Overhaul v7.0
 * 
 * Logic Overview:
 * 1. Initializes the premium environment by including core dependencies.
 * 2. Fetches database connectivity to ensure live stats (if needed).
 * 3. Renders a high-end 3D-styled Hero section with cinematic animations.
 * 4. Features "Prestige Stats" to showcase the scale of the digital archive.
 */
require_once 'includes/db_connect.php'; // Establish secure PDO connection
require_once 'includes/header.php';     // Load premium navigation and meta tags
?>

<main class="main-container">
    <!-- Luxury Cinematic Hero -->
    <section class="hero-lux">
        <div class="container" style="display: grid; grid-template-columns: 1.2fr 1fr; align-items: center; gap: 80px;">
            <!-- Left: Premium Content -->
            <div class="hero-text fade-up active">
                <p style="color: var(--gold); text-transform: uppercase; letter-spacing: 5px; font-weight: 600; margin-bottom: 20px;">The World's Finest Collection</p>
                <h1 style="font-family: var(--font-serif); font-size: 5rem; line-height: 0.9; margin-bottom: 30px;">
                    Greatness, <br>
                    <span style="color: var(--gold); font-style: italic;">Archived.</span>
                </h1>
                <p style="font-size: 1.1rem; opacity: 0.7; margin-bottom: 45px; line-height: 1.6;">
                    Explore 50+ masterpieces by iconic authors. From Einstein to Jobs, the journey of human brilliance starts here.
                </p>
                
                <div style="display: flex; gap: 20px;">
                    <a href="collection.php" class="btn-gold">Explore Archive</a>
                    <a href="author.php" class="btn-outline">Meet The Masters</a>
                </div>

                <!-- Live Sub-stats -->
                <div class="lux-stats">
                    <div class="stat-box">
                        <h4>53</h4>
                        <p>Real Masterpieces</p>
                    </div>
                    <div class="stat-box">
                        <h4>1M+</h4>
                        <p>Global Readers</p>
                    </div>
                    <div class="stat-box">
                        <h4>4.9</h4>
                        <p>Customer Rating</p>
                    </div>
                </div>
            </div>

            <!-- Right: 3D Visual Centerpiece -->
            <div class="fade-up active" style="position: relative; display: flex; justify-content: center; align-items: center;">
                <div class="scan-line"></div>
                <div class="glow-effect" style="position: absolute; width: 400px; height: 400px; background: radial-gradient(circle, var(--gold-glow) 0%, transparent 70%); z-index: -1;"></div>
                <img src="assets/images/cover_tech.png" alt="Steve Jobs Biography" class="float-book" style="width: 350px; border-radius: 10px; box-shadow: 0 40px 100px rgba(0,0,0,0.8);">
            </div>
        </div>
    </section>

    <!-- AI Recommendation Section -->
    <section class="section-padding ai-section" style="border-top: 1px solid var(--glass-border);">
        <div class="container">
            <div class="lux-title fade-up active">
                <p style="color: var(--neon-blue); letter-spacing: 5px; font-weight: 600; font-size: 0.7rem; margin-bottom: 15px; text-transform: uppercase;">Neural Intelligence Powered</p>
                <h2 style="color: var(--ivory);">AI-Curated <span style="color: var(--neon-blue); font-style: italic;">Selections.</span></h2>
                <div style="width: 100px; height: 2px; background: var(--neon-blue); margin: 0 auto;"></div>
            </div>

            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px;">
                <div class="glass-card fade-up active" style="animation-delay: 0.2s; border-color: rgba(0, 242, 255, 0.1);">
                    <div style="color: var(--neon-blue); font-size: 2rem; margin-bottom: 20px;"><i class="fas fa-brain"></i></div>
                    <h3 style="font-family: var(--font-serif); margin-bottom: 15px;">Smart Match</h3>
                    <p style="color: var(--text-dim); font-size: 0.9rem;">Our AI analyzes your reading habits to find the perfect next masterpiece.</p>
                </div>
                <div class="glass-card fade-up active" style="animation-delay: 0.4s; border-color: rgba(0, 242, 255, 0.1);">
                    <div style="color: var(--neon-blue); font-size: 2rem; margin-bottom: 20px;"><i class="fas fa-microchip"></i></div>
                    <h3 style="font-family: var(--font-serif); margin-bottom: 15px;">Live Insights</h3>
                    <p style="color: var(--text-dim); font-size: 0.9rem;">Get AI-generated summaries and key takeaways for every book in the archive.</p>
                </div>
                <div class="glass-card fade-up active" style="animation-delay: 0.6s; border-color: rgba(0, 242, 255, 0.1);">
                    <div style="color: var(--neon-blue); font-size: 2rem; margin-bottom: 20px;"><i class="fas fa-project-diagram"></i></div>
                    <h3 style="font-family: var(--font-serif); margin-bottom: 15px;">Global Context</h3>
                    <p style="color: var(--text-dim); font-size: 0.9rem;">Connect related works through our neural knowledge graph of human thought.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding" style="background: var(--midnight-deep); border-top: 1px solid var(--glass-border);">
        <div class="container" style="display: flex; justify-content: space-around; text-align: center;">
            <div class="fade-up active" style="animation-delay: 0.1s;">
                <i class="fas fa-shipping-fast" style="font-size: 2.5rem; color: var(--gold); margin-bottom: 25px;"></i>
                <h4 style="font-size: 1.2rem; margin-bottom: 12px; font-family: var(--font-serif);">Instant Download</h4>
                <p style="color: var(--text-dim); font-size: 0.85rem; font-weight: 300;">Start reading within seconds.</p>
            </div>
            <div class="fade-up active" style="animation-delay: 0.3s;">
                <i class="fas fa-shield-alt" style="font-size: 2.5rem; color: var(--gold); margin-bottom: 25px;"></i>
                <h4 style="font-size: 1.2rem; margin-bottom: 12px; font-family: var(--font-serif);">Secure Access</h4>
                <p style="color: var(--text-dim); font-size: 0.85rem; font-weight: 300;">Every book is original and safe.</p>
            </div>
            <div class="fade-up active" style="animation-delay: 0.5s;">
                <i class="fas fa-heart" style="font-size: 2.5rem; color: var(--gold); margin-bottom: 25px;"></i>
                <h4 style="font-size: 1.2rem; margin-bottom: 12px; font-family: var(--font-serif);">Global Voices</h4>
                <p style="color: var(--text-dim); font-size: 0.85rem; font-weight: 300;">Available in English, Urdu, and Arabic.</p>
            </div>
        </div>
    </section>
</main>

<?php require_once 'includes/footer.php'; ?>
