<?php
/**
 * Cinematic Feedback - Massive Luxury Overhaul v8.0
 * 
 * Logic Overview:
 * 1. Capture user insights (POST request) including Identity, Prestige Rating, and Critique.
 * 2. Relational Persistence: Insert the feedback record into the 'testimonials' table.
 * 3. User Experience: Display a 'Supreme Insight' confirmation message upon success.
 * 4. Dynamic Content: Retrieve and display the 5 most recent 'Global Voices' (Testimonials) from the vault.
 */
require_once 'includes/db_connect.php'; // Persistent link bridge
require_once 'includes/header.php';     // Visual shell

// LOGIC: Process incoming Critique initialization
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'] ?? 'Anonymous';
    $rating = $_POST['rating'] ?? 5;
    $comment = $_POST['comment'] ?? '';

    // STEP 1: Basic validation - ensure the critique is not empty
    if (!empty($comment)) {
        // STEP 2: Securely persist the testimonial in the database vault
        $stmt = $pdo->prepare("INSERT INTO testimonials (name, rating, comment) VALUES (?, ?, ?)");
        $stmt->execute([$name, $rating, $comment]);
        $message = "Your supreme insight has been recorded. Thank you.";
    }
}

// LOGIC: Fetch the most recent 5 'Global Voices' to display in the showcase
$testimonials = $pdo->query("SELECT * FROM testimonials ORDER BY created_at DESC LIMIT 5")->fetchAll();
?>

<section class="section-padding" style="background: radial-gradient(circle at 10% 10%, #0a0a0c 0%, #050505 100%); min-height: 100vh; padding-top: 150px;">
    <div class="container" style="max-width: 900px;">
        
        <div class="lux-title fade-up active" style="text-align: center; margin-bottom: 80px;">
            <p style="color: var(--gold); letter-spacing: 5px; font-size: 0.75rem; margin-bottom: 15px;">MEMBER INSIGHTS</p>
            <h2 style="font-size: 3.5rem;">Elite <span style="color: var(--gold); font-style: italic;">Critique.</span></h2>
            <div class="gold-bar" style="margin-top: 20px;"></div>
        </div>

        <!-- Success Alert -->
        <?php if($message): ?>
            <div class="glass-card" style="padding: 30px; text-align: center; border-color: var(--gold); margin-bottom: 50px; border-radius: 20px;">
                <p style="color: var(--gold); font-weight: 800;"><?php echo $message; ?></p>
            </div>
        <?php endif; ?>

        <!-- Feedback Form -->
        <div class="glass-card" style="padding: 60px; border-radius: 40px; margin-bottom: 80px;">
            <form method="POST" action="feedback.php">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px; margin-bottom: 40px;">
                    <div>
                        <label style="display: block; color: var(--gold); font-size: 0.7rem; text-transform: uppercase; letter-spacing: 3px; font-weight: 800; margin-bottom: 15px;">Your Name</label>
                        <input type="text" name="name" required placeholder="Signature" 
                               style="width: 100%; background: transparent; border: none; border-bottom: 1px solid var(--glass-border); padding: 15px 0; color: var(--ivory); font-size: 1.1rem; outline: none; transition: var(--transition-royal);"
                               onfocus="this.style.borderBottomColor='var(--gold)';"
                               onblur="this.style.borderBottomColor='var(--glass-border)';">
                    </div>
                    <div>
                        <label style="display: block; color: var(--gold); font-size: 0.7rem; text-transform: uppercase; letter-spacing: 3px; font-weight: 800; margin-bottom: 15px;">Prestige Rating</label>
                        <select name="rating" style="width: 100%; background: transparent; border: none; border-bottom: 1px solid var(--glass-border); padding: 15px 0; color: var(--gold); font-size: 1.1rem; outline: none; transition: var(--transition-royal); cursor: pointer;">
                            <option value="5">★★★★★ Exceptional</option>
                            <option value="4">★★★★ Masterful</option>
                            <option value="3">★★★ Admirable</option>
                            <option value="2">★★ Mediocre</option>
                            <option value="1">★ Subpar</option>
                        </select>
                    </div>
                </div>

                <div style="margin-bottom: 60px;">
                    <label style="display: block; color: var(--gold); font-size: 0.7rem; text-transform: uppercase; letter-spacing: 3px; font-weight: 800; margin-bottom: 15px;">Detailed Critique</label>
                    <textarea name="comment" required placeholder="Share your experience within our archive..."
                              style="width: 100%; background: transparent; border: none; border-bottom: 1px solid var(--glass-border); padding: 15px 0; color: var(--ivory); font-size: 1.1rem; outline: none; min-height: 120px; resize: none; transition: var(--transition-royal);"
                              onfocus="this.style.borderBottomColor='var(--gold)';"
                              onblur="this.style.borderBottomColor='var(--glass-border)';"></textarea>
                </div>

                <div style="text-align: center;">
                    <button type="submit" class="btn-gold" style="width: 100%; padding: 25px; border-radius: 50px; cursor: pointer; text-align: center;">Submit Insight</button>
                </div>
            </form>
        </div>

        <!-- Dynamic Reviews -->
        <div class="lux-title">
            <h3 style="font-size: 2rem; font-family: var(--font-serif); margin-bottom: 50px;">Global <span style="color: var(--gold); font-style: italic;">Voices.</span></h3>
        </div>

        <div style="display: grid; gap: 30px;">
            <?php foreach($testimonials as $t): ?>
                <div class="glass-card fade-up active" style="padding: 40px; border-radius: 30px; display: flex; gap: 30px; align-items: flex-start;">
                    <div style="width: 60px; height: 60px; background: rgba(255,255,255,0.05); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; color: var(--gold); font-size: 1.5rem; border: 1px solid var(--glass-border);">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <div style="flex: 1;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                            <p style="font-weight: 800; font-family: var(--font-serif); font-size: 1.4rem; color: var(--ivory);"><?php echo htmlspecialchars($t['name']); ?></p>
                            <p style="color: var(--gold); font-size: 0.8rem; letter-spacing: 2px;">
                                <?php echo str_repeat('★', $t['rating']); ?>
                            </p>
                        </div>
                        <p style="color: var(--text-dim); line-height: 1.8; font-size: 1rem; italic;">"<?php echo htmlspecialchars($t['comment']); ?>"</p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
