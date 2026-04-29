<?php
/**
 * Cinematic Library - Massive Luxury Overhaul v8.0
 * 
 * Logic Overview:
 * 1. Capture user discovery preferences (Language & Category) from URL parameters.
 * 2. Dynamically fetch unique filter options from the 'books' table for the sidebar.
 * 3. Construct a secure, multi-dimensional SQL query using Prepared Statements.
 * 4. Execute and fetch results into a 'Vault' grid for the user.
 */
require_once 'includes/db_connect.php'; // Core database engine
require_once 'includes/header.php';     // Navigation and SEO

// LOGIC: Initialize discovery filters with 'All' as default state
$lang_filter = $_GET['language'] ?? 'All';
$cat_filter = $_GET['category'] ?? 'All';

// LOGIC: Fetch dynamic filter lists to ensure sidebar stays updated with new inventory
$all_langs = $pdo->query("SELECT DISTINCT language FROM books ORDER BY language")->fetchAll(PDO::FETCH_COLUMN);
$all_cats = $pdo->query("SELECT DISTINCT category FROM books ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);

// LOGIC: Construct the Enterprise Search Query
$sql = "SELECT * FROM books WHERE 1=1";
$params = [];

// Apply Language Constraint if specific filter is active
if ($lang_filter !== 'All') {
    $sql .= " AND language = ?";
    $params[] = $lang_filter;
}

// Apply Category Constraint if specific filter is active
if ($cat_filter !== 'All') {
    $sql .= " AND category = ?";
    $params[] = $cat_filter;
}

// Sort by newest additions first for a dynamic feel
$sql .= " ORDER BY created_at DESC";

// Execute prepared statement to protect against SQL Injection
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$books = $stmt->fetchAll();
?>

<section class="section-padding" style="background: radial-gradient(circle at 50% 50%, #0a0a0c 0%, #050505 100%); min-height: 100vh; padding-top: 150px;">
    <div class="container" style="display: grid; grid-template-columns: 320px minmax(0, 1fr); gap: 60px;">
        
        <!-- Luxury Floating Sidebar -->
        <aside class="fade-left active">
            <div class="glass-card" style="position: sticky; top: 140px; padding: 40px; border-radius: 40px;">
                <h3 style="color: var(--gold); font-family: var(--font-serif); font-size: 1.2rem; margin-bottom: 40px; letter-spacing: 2px;">DISCOVERY</h3>
                
                <!-- Language Filter -->
                <div style="margin-bottom: 50px;">
                    <p style="font-weight: 800; margin-bottom: 25px; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 3px; color: var(--text-dim);">Languages</p>
                    <ul style="list-style: none; padding: 0;">
                        <li style="margin-bottom: 15px;">
                            <a href="collection.php?category=<?php echo urlencode($cat_filter); ?>&language=All" 
                               style="text-decoration: none; color: <?php echo $lang_filter == 'All' ? 'var(--gold)' : 'var(--text-dim)'; ?>; transition: var(--transition-royal); font-weight: <?php echo $lang_filter == 'All' ? '800' : '300'; ?>;">
                               All Archive
                            </a>
                        </li>
                        <?php foreach($all_langs as $lang): ?>
                            <li style="margin-bottom: 15px;">
                                <a href="collection.php?category=<?php echo urlencode($cat_filter); ?>&language=<?php echo urlencode($lang); ?>" 
                                   style="text-decoration: none; color: <?php echo $lang_filter == $lang ? 'var(--gold)' : 'var(--text-dim)'; ?>; transition: var(--transition-royal); font-weight: <?php echo $lang_filter == $lang ? '800' : '300'; ?>;">
                                   <?php echo htmlspecialchars($lang); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Category Filter -->
                <div>
                    <p style="font-weight: 800; margin-bottom: 25px; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 3px; color: var(--text-dim);">Categories</p>
                    <ul style="list-style: none; padding: 0;">
                        <li style="margin-bottom: 15px;">
                            <a href="collection.php?language=<?php echo urlencode($lang_filter); ?>&category=All" 
                               style="text-decoration: none; color: <?php echo $cat_filter == 'All' ? 'var(--gold)' : 'var(--text-dim)'; ?>; transition: var(--transition-royal); font-weight: <?php echo $cat_filter == 'All' ? '800' : '300'; ?>;">
                               All Collections
                            </a>
                        </li>
                        <?php foreach($all_cats as $cat): ?>
                            <li style="margin-bottom: 15px;">
                                <a href="collection.php?language=<?php echo urlencode($lang_filter); ?>&category=<?php echo urlencode($cat); ?>" 
                                   style="text-decoration: none; color: <?php echo $cat_filter == $cat ? 'var(--gold)' : 'var(--text-dim)'; ?>; transition: var(--transition-royal); font-weight: <?php echo $cat_filter == $cat ? '800' : '300'; ?>;">
                                   <?php echo htmlspecialchars($cat); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div style="margin-top: 50px; padding-top: 30px; border-top: 1px solid var(--glass-border);">
                    <p style="font-size: 0.65rem; color: var(--text-dim); line-height: 1.8; letter-spacing: 1px;">
                        Curating <?php echo count($books); ?> masterpieces for your elite collection.
                    </p>
                </div>
            </div>
        </aside>

        <!-- Dynamic Content Grid -->
        <main>
            <div class="lux-title fade-up active" style="text-align: left; margin-bottom: 60px;">
                <p style="color: var(--gold); letter-spacing: 5px; font-size: 0.7rem; margin-bottom: 15px;">E-Book ARCHIVE</p>
                <h2 style="font-size: 3.5rem;">Library <span style="color: var(--gold); font-style: italic;">Vault.</span></h2>
            </div>

            <div class="grid" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 50px;">
                <?php foreach($books as $index => $book): 
                    // Visual Variant Logic
                    $variant = ($book['id'] * 137) % 360; 
                    $brightness = 90 + (($book['id'] * 7) % 20); 
                    $delay = ($index % 10) * 0.1; // Staggered reveal
                ?>
                    <div class="glass-card fade-up active card-shimmer" style="display: flex; flex-direction: column; padding: 40px; border-radius: 40px; animation-delay: <?php echo $delay; ?>s; text-align: center;">
                        <!-- Book Cover with Hover Glow -->
                        <div style="margin-bottom: 25px; position: relative; height: 260px; display: flex; align-items: center; justify-content: center;">
                            <div class="glow-effect" style="position: absolute; width: 100%; height: 100%; background: radial-gradient(circle, var(--gold-glow) 0%, transparent 75%); z-index: -1; opacity: 0.3;"></div>
                            <img src="assets/images/<?php echo $book['cover_image_url'] ?: 'book_cover.png'; ?>" 
                                 class="float-book"
                                 style="max-height: 100%; max-width: 100%; border-radius: 12px; box-shadow: 0 20px 40px rgba(0,0,0,0.6); border: 1px solid var(--glass-border); filter: hue-rotate(<?php echo $variant; ?>deg) brightness(<?php echo $brightness; ?>%);">
                        </div>

                        <!-- Content Stack -->
                        <div style="flex-grow: 1; display: flex; flex-direction: column;">
                            <p style="color: var(--gold); font-weight: 800; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 4px; margin-bottom: 12px; opacity: 0.8;"><?php echo htmlspecialchars($book['category']); ?></p>
                            <h3 style="margin-bottom: 10px; font-size: 1.6rem; font-family: var(--font-serif); line-height: 1.2; height: 1.2em; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="<?php echo htmlspecialchars($book['title']); ?>">
                                <?php echo htmlspecialchars($book['title']); ?>
                            </h3>
                            <p style="font-size: 0.95rem; color: var(--text-dim); margin-bottom: 25px; font-weight: 300;">By <span style="color: var(--ivory); font-weight: 600;"><?php echo htmlspecialchars($book['author']); ?></span></p>
                            
                            <!-- Bottom Action Area -->
                            <div style="padding-top: 25px; margin-top: auto; border-top: 1px solid var(--glass-border); display: grid; grid-template-columns: 1fr auto 1fr; align-items: center; gap: 15px;">
                                <!-- Left: Add Button -->
                                <div style="text-align: left;">
                                    <a href="add_to_cart.php?id=<?php echo $book['id']; ?>&title=<?php echo urlencode($book['title']); ?>&price=<?php echo $book['price']; ?>" 
                                       class="btn-gold" style="padding: 12px 25px; font-size: 0.8rem; border-radius: 12px; display: inline-block; font-weight: 600;">Add</a>
                                </div>
                                
                                <!-- Center: Price -->
                                <div style="text-align: center;">
                                    <p style="color: var(--gold); font-weight: 500; font-size: 1.5rem; margin: 0;">$<?php echo number_format($book['price'], 2); ?></p>
                                </div>
                                
                                <!-- Right: Details Button -->
                                <div style="text-align: right;">
                                    <a href="detail.php?id=<?php echo $book['id']; ?>" 
                                       class="btn-outline" style="padding: 12px 25px; border-radius: 12px; font-size: 0.8rem; letter-spacing: 1px; display: inline-block; font-weight: 600;">Details</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <?php if (count($books) === 0): ?>
                <div class="glass-card" style="text-align: center; padding: 120px; border-radius: 40px; margin-top: 50px;">
                    <i class="fas fa-fingerprint" style="font-size: 4rem; color: var(--gold); opacity: 0.3; margin-bottom: 30px;"></i>
                    <h3 style="font-family: var(--font-serif); font-size: 2rem; margin-bottom: 15px;">No Records Found.</h3>
                    <p style="color: var(--text-dim); max-width: 400px; margin: 0 auto;">Our curators couldn't find any masterpieces matching your specific filter criteria.</p>
                </div>
            <?php endif; ?>
        </main>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
