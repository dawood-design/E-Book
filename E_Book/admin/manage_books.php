<?php
/**
 * Archive Management Hub - CRUD v2.0
 * 
 * Logic Overview:
 * 1. Authorization: Ensure the active session has Administrative privileges.
 * 2. Delete Logic: Purge records from the 'books' table using a secure ID-based prepared statement.
 * 3. Persistence Logic (Add/Edit): 
 *    - Captures and sanitizes high-fidelity book data (Title, Author, Domain, Value).
 *    - Performs an ATOMIC Insert or Update operation based on the 'action' parameter.
 * 4. Data Retrieval: Fetches the entire archive sorted by 'created_at' for administrative review.
 */
require_once '../includes/db_connect.php'; // Persistent link bridge
require_once '../includes/admin_check.php'; // Admin authorization utility
require_once '../includes/header.php';      // Visual shell

// LOGIC: Initialize operational state
$message = "";
$is_error = false;

// LOGIC: Handle the 'Record Purge' (Delete) request
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    try {
        $stmt = $pdo->prepare("DELETE FROM books WHERE id = ?");
        $stmt->execute([$id]);
        $message = "Archive record purged successfully.";
    } catch (Exception $e) {
        $message = "Error purging record: " . $e->getMessage();
        $is_error = true;
    }
}

// LOGIC: Handle 'Entry Integration / Refinement' (Add/Edit) requests
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    // Sanitize and validate incoming masterpiece data
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $category = trim($_POST['category']);
    $language = trim($_POST['language']);
    $price = (float)$_POST['price'];
    $description = trim($_POST['description']);
    $id = isset($_POST['id']) ? (int)$_POST['id'] : null;

    try {
        // STEP 1: Integration (Add) Logic
        if ($_POST['action'] == 'add') {
            $stmt = $pdo->prepare("INSERT INTO books (title, author, category, language, price, description) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$title, $author, $category, $language, $price, $description]);
            $message = "New masterpiece integrated into the vault.";
        } 
        // STEP 2: Refinement (Edit) Logic
        elseif ($_POST['action'] == 'edit' && $id) {
            $stmt = $pdo->prepare("UPDATE books SET title = ?, author = ?, category = ?, language = ?, price = ?, description = ? WHERE id = ?");
            $stmt->execute([$title, $author, $category, $language, $price, $description, $id]);
            $message = "Archive record refined.";
        }
    } catch (Exception $e) {
        // FAILURE RECOVERY: Handle data operation exceptions
        $message = "Operation failed: " . $e->getMessage();
        $is_error = true;
    }
}

// LOGIC: Retrieve the updated archive list for the dashboard
$books = $pdo->query("SELECT * FROM books ORDER BY created_at DESC")->fetchAll();
?>

<section class="section-padding" style="background: #050505; min-height: 100vh; padding-top: 150px;">
    <div class="container">
        
        <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 60px;">
            <div class="lux-title fade-up active" style="text-align: left; margin-bottom: 0;">
                <p style="color: var(--gold); letter-spacing: 5px; font-size: 0.7rem; margin-bottom: 15px; font-weight: 800;">VAULT MAINTENANCE</p>
                <h2 style="font-size: 3.5rem; font-family: var(--font-serif);">Library <span style="color: var(--gold); font-style: italic;">Records.</span></h2>
            </div>
            <button onclick="document.getElementById('entryForm').style.display = 'block'; window.scrollTo(0, 500);" class="btn-gold" style="padding: 15px 40px; border-radius: 50px;">
                <i class="fas fa-plus"></i> &nbsp; Integrate New Item
            </button>
        </div>

        <?php if ($message): ?>
            <div class="glass-card" style="padding: 20px; text-align: center; border-color: <?php echo $is_error ? '#ff4d4d' : 'var(--gold)'; ?>; margin-bottom: 30px; border-radius: 15px;">
                <p style="color: <?php echo $is_error ? '#ff4d4d' : 'var(--gold)'; ?>; font-size: 0.85rem; font-weight: 600;"><?php echo $message; ?></p>
            </div>
        <?php endif; ?>

        <!-- Add/Edit Form (Hidden by default unless editing or adding) -->
        <div id="entryForm" class="glass-card fade-up" style="display: none; padding: 60px; border-radius: 40px; margin-bottom: 80px; border-color: var(--gold-glow);">
            <h3 id="formTitle" style="font-size: 2rem; margin-bottom: 40px; font-family: var(--font-serif);">Entry <span style="color: var(--gold);">Details</span></h3>
            <form id="bookForm" method="POST" action="manage_books.php">
                <input type="hidden" name="id" id="bookId">
                <input type="hidden" name="action" id="formAction" value="add">
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 30px;">
                    <div>
                        <label style="display: block; color: var(--gold); font-size: 0.65rem; text-transform: uppercase; letter-spacing: 2px; font-weight: 800; margin-bottom: 10px;">Masterpiece Title</label>
                        <input type="text" name="title" id="bookTitle" required style="width: 100%; background: rgba(255,255,255,0.02); border: 1px solid var(--glass-border); padding: 15px; border-radius: 12px; color: white;">
                    </div>
                    <div>
                        <label style="display: block; color: var(--gold); font-size: 0.65rem; text-transform: uppercase; letter-spacing: 2px; font-weight: 800; margin-bottom: 10px;">Archivist / Author</label>
                        <input type="text" name="author" id="bookAuthor" required style="width: 100%; background: rgba(255,255,255,0.02); border: 1px solid var(--glass-border); padding: 15px; border-radius: 12px; color: white;">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 30px; margin-bottom: 30px;">
                    <div>
                        <label style="display: block; color: var(--gold); font-size: 0.65rem; text-transform: uppercase; letter-spacing: 2px; font-weight: 800; margin-bottom: 10px;">Category</label>
                        <select name="category" id="bookCategory" style="width: 100%; background: #0a0a0c; border: 1px solid var(--glass-border); padding: 15px; border-radius: 12px; color: white;">
                            <option value="History">History</option>
                            <option value="Tech">Tech</option>
                            <option value="Nature">Nature</option>
                            <option value="Agriculture">Agriculture</option>
                            <option value="Funny">Funny</option>
                            <option value="Gaming">Gaming</option>
                            <option value="Personalities">Personalities</option>
                        </select>
                    </div>
                    <div>
                        <label style="display: block; color: var(--gold); font-size: 0.65rem; text-transform: uppercase; letter-spacing: 2px; font-weight: 800; margin-bottom: 10px;">Language</label>
                        <select name="language" id="bookLanguage" style="width: 100%; background: #0a0a0c; border: 1px solid var(--glass-border); padding: 15px; border-radius: 12px; color: white;">
                            <option value="English">English</option>
                            <option value="Urdu">Urdu</option>
                            <option value="Arabic">Arabic</option>
                        </select>
                    </div>
                    <div>
                        <label style="display: block; color: var(--gold); font-size: 0.65rem; text-transform: uppercase; letter-spacing: 2px; font-weight: 800; margin-bottom: 10px;">Acquisition Value ($)</label>
                        <input type="number" step="0.01" name="price" id="bookPrice" required style="width: 100%; background: rgba(255,255,255,0.02); border: 1px solid var(--glass-border); padding: 15px; border-radius: 12px; color: white;">
                    </div>
                </div>

                <div style="margin-bottom: 40px;">
                    <label style="display: block; color: var(--gold); font-size: 0.65rem; text-transform: uppercase; letter-spacing: 2px; font-weight: 800; margin-bottom: 10px;">Brief Narrative</label>
                    <textarea name="description" id="bookDescription" rows="4" style="width: 100%; background: rgba(255,255,255,0.02); border: 1px solid var(--glass-border); padding: 15px; border-radius: 12px; color: white; resize: none;"></textarea>
                </div>

                <div style="display: flex; gap: 20px;">
                    <button type="submit" class="btn-gold" style="padding: 18px 60px; border-radius: 50px;">Commit Entry</button>
                    <button type="button" onclick="document.getElementById('entryForm').style.display = 'none';" class="btn-outline" style="padding: 18px 40px; border-radius: 50px;">Cancel</button>
                </div>
            </form>
        </div>

        <!-- Book List Table -->
        <div class="glass-card" style="padding: 0; border-radius: 30px; overflow: hidden;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="background: rgba(212, 175, 55, 0.05); border-bottom: 1px solid var(--glass-border);">
                        <th style="padding: 25px 30px; color: var(--gold); font-size: 0.65rem; text-transform: uppercase; letter-spacing: 2px;">Title & Author</th>
                        <th style="padding: 25px 30px; color: var(--gold); font-size: 0.65rem; text-transform: uppercase; letter-spacing: 2px;">Domain</th>
                        <th style="padding: 25px 30px; color: var(--gold); font-size: 0.65rem; text-transform: uppercase; letter-spacing: 2px;">Value</th>
                        <th style="padding: 25px 30px; color: var(--gold); font-size: 0.65rem; text-transform: uppercase; letter-spacing: 2px; text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($books)): ?>
                        <tr>
                            <td colspan="4" style="padding: 60px; text-align: center; color: var(--text-dim);">The vault is currently empty.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($books as $book): ?>
                            <tr style="border-bottom: 1px solid var(--glass-border); transition: var(--transition-royal);" onmouseover="this.style.background='rgba(255,255,255,0.01)';" onmouseout="this.style.background='transparent';">
                                <td style="padding: 25px 30px;">
                                    <p style="color: var(--ivory); font-weight: 600; margin-bottom: 5px;"><?php echo htmlspecialchars($book['title']); ?></p>
                                    <p style="color: var(--text-dim); font-size: 0.75rem;">By <?php echo htmlspecialchars($book['author']); ?></p>
                                </td>
                                <td style="padding: 25px 30px;">
                                    <span style="display: inline-block; padding: 5px 12px; background: rgba(255,255,255,0.05); border-radius: 20px; font-size: 0.7rem; color: var(--gold); border: 1px solid var(--gold-glow);">
                                        <?php echo htmlspecialchars($book['category']); ?> (<?php echo htmlspecialchars($book['language']); ?>)
                                    </span>
                                </td>
                                <td style="padding: 25px 30px;">
                                    <p style="color: var(--ivory); font-weight: 800;">$<?php echo number_format($book['price'], 2); ?></p>
                                </td>
                                <td style="padding: 25px 30px; text-align: right;">
                                    <button onclick='editBook(<?php echo json_encode($book); ?>)' style="background: none; border: none; color: var(--gold); cursor: pointer; margin-right: 20px; font-size: 1rem;"><i class="fas fa-pen-nib"></i></button>
                                    <a href="manage_books.php?delete=<?php echo $book['id']; ?>" onclick="return confirm('Purge this record permanently?')" style="color: #ff4d4d; font-size: 1rem;"><i class="fas fa-trash-alt"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
</section>

<script>
function editBook(book) {
    document.getElementById('entryForm').style.display = 'block';
    document.getElementById('formTitle').innerHTML = 'Refine <span style="color: var(--gold);">Entry</span>';
    document.getElementById('formAction').value = 'edit';
    document.getElementById('bookId').value = book.id;
    document.getElementById('bookTitle').value = book.title;
    document.getElementById('bookAuthor').value = book.author;
    document.getElementById('bookCategory').value = book.category;
    document.getElementById('bookLanguage').value = book.language;
    document.getElementById('bookPrice').value = book.price;
    document.getElementById('bookDescription').value = book.description;
    window.scrollTo({ top: 400, behavior: 'smooth' });
}
</script>

<?php require_once '../includes/footer.php'; ?>
