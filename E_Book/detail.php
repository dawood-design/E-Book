<?php
/**
 * Cinematic Details - Massive Luxury Overhaul v8.0
 * 
 * Logic Overview:
 * 1. Capture the unique 'Masterpiece Identity' (ID) from the URL parameter.
 * 2. Secure Retrieval: Query the 'books' table using a Prepared Statement 
 *    to prevent identity manipulation (SQL Injection).
 * 3. Validation: If the record doesn't exist, redirect the user back to the 
 *    main Library vault to ensure a seamless navigation flow.
 * 4. Experience Rendering: Displays granular book data (Pages, Language, Description) 
 *    in a premium Parallax-split layout.
 */
require_once 'includes/db_connect.php'; // Persistent connection bridge

// LOGIC: Capture and validate identity
$id = $_GET['id'] ?? 0;

// LOGIC: Fetch the specific record from the database vault
$stmt = $pdo->prepare("SELECT * FROM books WHERE id = ?");
$stmt->execute([$id]);
$book = $stmt->fetch();

// LOGIC: Routing security - prevent access to non-existent archive pages
if (!$book) {
    header("Location: collection.php");
    exit;
}

require_once 'includes/header.php';
?>

<section class="hero-lux" style="padding-top: 150px; min-height: 100vh; background: radial-gradient(circle at 10% 10%, rgba(212, 175, 55, 0.05) 0%, transparent 40%);">
    <div class="container" style="display: grid; grid-template-columns: 1fr 1fr; align-items: center; gap: 80px;">
        
        <!-- Left: Cinematic 3D Visual -->
        <div class="fade-up active" style="position: relative; display: flex; justify-content: center; align-items: center;">
            <div class="glow-effect" style="position: absolute; width: 450px; height: 450px; background: radial-gradient(circle, var(--gold-glow) 0%, transparent 70%); z-index: -1;"></div>
            <img src="assets/images/<?php echo $book['cover_image_url'] ?: 'book_cover.png'; ?>" 
                 alt="<?php echo htmlspecialchars($book['title']); ?>" 
                 class="float-book" 
                 style="width: 450px; border-radius: 15px; box-shadow: 0 50px 100px rgba(0,0,0,0.8); filter: brightness(1.1) drop-shadow(0 0 20px rgba(212,175,55,0.2));">
            
            <div style="position: absolute; bottom: -60px; display: flex; gap: 30px;">
                 <div class="glass-card" style="padding: 15px 30px; border-radius: 15px; border-color: var(--glass-border);">
                     <p style="font-size: 0.6rem; text-transform: uppercase; letter-spacing: 2px; color: var(--gold); margin-bottom: 5px;">Pages</p>
                     <p style="font-weight: 800; font-size: 1.2rem;"><?php echo $book['pages']; ?></p>
                 </div>
                 <div class="glass-card" style="padding: 15px 30px; border-radius: 15px; border-color: var(--glass-border);">
                     <p style="font-size: 0.6rem; text-transform: uppercase; letter-spacing: 2px; color: var(--gold); margin-bottom: 5px;">Language</p>
                     <p style="font-weight: 800; font-size: 1.2rem;"><?php echo $book['language']; ?></p>
                 </div>
            </div>
        </div>

        <!-- Right: Elegant Content -->
        <div class="hero-text fade-up active" style="padding-left: 40px;">
            <p style="color: var(--gold); text-transform: uppercase; letter-spacing: 5px; font-weight: 600; margin-bottom: 20px; font-size: 0.75rem;"><?php echo htmlspecialchars($book['category']); ?> Collection</p>
            <h1 style="font-family: var(--font-serif); font-size: 4.5rem; line-height: 0.95; margin-bottom: 30px;">
                <?php echo htmlspecialchars($book['title']); ?>
            </h1>
            <p style="font-size: 1.4rem; font-weight: 300; margin-bottom: 30px; color: var(--ivory); opacity: 0.9;">
                By <span style="color: var(--gold); font-family: var(--font-serif); font-style: italic; font-weight: 900;"><?php echo htmlspecialchars($book['author']); ?></span>
            </p>
            
            <div class="glass-card" style="padding: 40px; border-radius: 25px; margin-bottom: 45px; background: rgba(255,255,255,0.02);">
                <p style="font-size: 1rem; line-height: 1.8; color: var(--text-dim);">
                    <?php echo htmlspecialchars($book['description']); ?>
                </p>
            </div>

            <div style="display: flex; align-items: center; gap: 40px;">
                <div>
                    <p style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 3px; color: var(--text-dim); margin-bottom: 10px;">Market Price</p>
                    <p style="color: var(--gold); font-weight: 800; font-size: 3rem; line-height: 1;">$<?php echo number_format($book['price'], 2); ?></p>
                </div>
                <div style="flex-grow: 1; display: flex; gap: 15px;">
                    <a href="add_to_cart.php?id=<?php echo $book['id']; ?>&title=<?php echo urlencode($book['title']); ?>&price=<?php echo $book['price']; ?>" 
                       class="btn-gold" style="flex-grow: 2; text-align: center; padding: 25px;">Acquire Now</a>
                    <a href="collection.php" class="btn-outline" style="flex-grow: 1; text-align: center; padding: 25px; border-radius: 50px;">Archive</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Wisdom Strip -->
<section class="section-padding" style="background: var(--midnight-deep); border-top: 1px solid var(--glass-border);">
    <div class="container">
        <div class="lux-title fade-up active">
            <h2 style="font-size: 2.5rem;">The <span style="color: var(--gold); font-style: italic;">Elite</span> Selection</h2>
            <p style="color: var(--text-dim); font-size: 0.85rem; letter-spacing: 2px;">AUTHENTIC • ORIGINAL • SUPREME</p>
            <div class="gold-bar" style="margin-top: 20px;"></div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
