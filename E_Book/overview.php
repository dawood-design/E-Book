<?php
/**
 * Cinematic Overview - Educational Deep-Dive v8.0
 * 
 * Logic Overview:
 * 1. Initialize the global environment and include the premium visual shell.
 * 2. Narrative Experience: Renders a structured breakdown of the archive's educational 
 *    journey (Chapters 01-04).
 * 3. Visual Rendering: Features a high-fidelity split-screen with 'Antique Cover' 
 *    visualization and 3D perspective transforms.
 * 4. UX Flow: Provides historical context to the digital collection to enhance user value.
 */
require_once 'includes/db_connect.php'; // Persistent link bridge
require_once 'includes/header.php';     // Visual shell
?>

<section class="section-padding">
    <div class="container">
        <div class="section-title fade-up">
            <h2>Book Overview</h2>
            <p style="color: #666; max-width: 700px; margin: 20px auto;">A deep dive into the evolution of human knowledge, from the earliest scrolls to the digital age.</p>
            <div class="underline"></div>
        </div>

        <div class="grid grid-2" style="gap: 100px; align-items: center;">
            <div class="overview-text fade-left">
                <h3 style="margin-bottom: 20px; font-size: 2.2rem; color: var(--bg-dark);">The Journey of Antiquity</h3>
                <p style="margin-bottom: 30px; line-height: 2; color: #555; font-size: 1.1rem;">
                    Step into a world where every page tells a story of survival. This collection isn't just about reading; it's about preserving the physical soul of literature in a high-fidelity digital format.
                </p>
                
                <div class="chapter-list">
                    <div style="padding: 20px 0; border-bottom: 1px solid #eee;">
                        <h4 style="color: var(--coral);">01. The Origin of Vellum</h4>
                        <p style="font-size: 0.9rem; color: #888;">How biological materials were transformed into the first durable canvases for thought.</p>
                    </div>
                    <div style="padding: 20px 0; border-bottom: 1px solid #eee;">
                        <h4 style="color: var(--coral);">02. Scribes & Monasteries</h4>
                        <p style="font-size: 0.9rem; color: #888;">The silent work of thousands that kept human knowledge alive through the dark ages.</p>
                    </div>
                    <div style="padding: 20px 0; border-bottom: 1px solid #eee;">
                        <h4 style="color: var(--coral);">03. The Printing Revolution</h4>
                        <p style="font-size: 0.9rem; color: #888;">When Gutenberg changed the world and democratized the power of the word.</p>
                    </div>
                    <div style="padding: 20px 0; border-bottom: 1px solid #eee;">
                        <h4 style="color: var(--coral);">04. Alexandria Reborn</h4>
                        <p style="font-size: 0.9rem; color: #888;">Modern digital archiving techniques that ensure we never lose our history again.</p>
                    </div>
                </div>
            </div>
            
            <div class="zoom-in" style="display: flex; justify-content: center; position: relative;">
                <div style="position: absolute; width: 400px; height: 400px; background: var(--coral); border-radius: 50%; filter: blur(100px); opacity: 0.1; z-index: 0;"></div>
                <div style="width: 350px; z-index: 1;">
                    <img src="assets/images/cover_antique.png" alt="Book Cover" style="width: 100%; border-radius: 12px; box-shadow: 0 40px 80px rgba(0,0,0,0.3); transform: perspective(1000px) rotateY(-10deg);">
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
