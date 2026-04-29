<?php
/**
 * Cinematic Contact - Massive Luxury Overhaul v8.0
 * 
 * Logic Overview:
 * 1. Capture user inquiries (POST request) via the Concierge Portal.
 * 2. Sanitize and Validate: Ensure all identity and message fields are present and the email 
 *    format is globally valid.
 * 3. Relational Persistence: Insert the inquiry record into the 'contact_messages' table.
 * 4. User Experience: Display a 'Curator Confirmation' message to reassure the user of receipt.
 * 5. Visual Rendering: Features a high-contrast layout with a luxury HQ profile.
 */
require_once 'includes/db_connect.php'; // Database bridge
require_once 'includes/header.php';     // Visual shell 

// LOGIC: Process incoming Inquiry initialization
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_contact'])) {
    // Sanitize input data
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $msg = trim($_POST['message']);

    // STEP 1: Comprehensive validation of all required fields
    if (!empty($name) && !empty($email) && !empty($subject) && !empty($msg)) {
        // STEP 2: Verify the integrity of the provided email address
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            try {
                // STEP 3: Securely persist the message in the database vault
                $sql = "INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$name, $email, $subject, $msg]);
                $message = "Your inquiry has been received by our curators. We will contact you shortly.";
            } catch (PDOException $e) {
                // FAILURE RECOVERY: Handle database exceptions
                $message = "Communication Breach: " . $e->getMessage();
            }
        } else {
            $message = "Please enter a valid global email address.";
        }
    } else {
        $message = "All fields are required to initialize an inquiry.";
    }
}
?>

<section class="section-padding" style="background: radial-gradient(circle at 10% 90%, #0a0a0c 0%, #050505 100%); min-height: 100vh; padding-top: 150px;">
    <div class="container">
        
        <div class="lux-title fade-up active" style="text-align: center; margin-bottom: 80px;">
            <p style="color: var(--gold); letter-spacing: 5px; font-size: 0.75rem; margin-bottom: 15px;">GET IN TOUCH</p>
            <h2 style="font-size: 3.5rem;">Concierge <span style="color: var(--gold); font-style: italic;">Portal.</span></h2>
            <div class="gold-bar" style="margin-top: 20px;"></div>
        </div>

        <?php if ($message): ?>
            <div class="glass-card" style="max-width: 600px; margin: 0 auto 50px; padding: 25px; text-align: center; border-color: var(--gold); border-radius: 20px;">
                <p style="color: var(--gold); font-weight: 800; font-size: 0.9rem;"><?php echo htmlspecialchars($message); ?></p>
            </div>
        <?php endif; ?>

        <div style="display: grid; grid-template-columns: 400px 1fr; gap: 80px;">
            
            <!-- Luxury Info Panel -->
            <div class="fade-left active">
                <div class="glass-card" style="padding: 50px; border-radius: 40px; border-color: var(--gold); border-width: 2px;">
                    <h3 style="font-family: var(--font-serif); font-size: 2rem; margin-bottom: 30px; color: var(--gold);">Global HQ</h3>
                    <p style="color: var(--text-dim); margin-bottom: 50px; line-height: 1.8;">
                        Our core operations are centered in the historic district of Alexandria, Egypt—connecting ancient wisdom with modern digital archives.
                    </p>
                    
                    <div style="margin-bottom: 40px; display: flex; align-items: center; gap: 25px;">
                        <i class="fas fa-map-marker-alt" style="color: var(--gold); font-size: 1.5rem;"></i>
                        <div>
                            <p style="color: var(--ivory); font-weight: 800; font-size: 1rem; margin-bottom: 5px;">Historic Alexandria</p>
                            <p style="color: var(--text-dim); font-size: 0.75rem; letter-spacing: 1px;">Library Square, Egypt</p>
                        </div>
                    </div>
                    
                    <div style="margin-bottom: 40px; display: flex; align-items: center; gap: 25px;">
                        <i class="fas fa-id-card-alt" style="color: var(--gold); font-size: 1.5rem;"></i>
                        <div>
                            <p style="color: var(--ivory); font-weight: 800; font-size: 1rem; margin-bottom: 5px;">Direct Line</p>
                            <p style="color: var(--text-dim); font-size: 0.75rem; letter-spacing: 1px;">+20 3-484-archive</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Luxury Contact Form -->
            <div class="fade-right active">
                <div class="glass-card" style="padding: 60px; border-radius: 40px;">
                    <form method="POST" action="contact.php">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px; margin-bottom: 40px;">
                            <div>
                                <label style="display: block; color: var(--gold); font-size: 0.7rem; text-transform: uppercase; letter-spacing: 3px; font-weight: 800; margin-bottom: 15px;">Identity</label>
                                <input type="text" name="name" required placeholder="Signature" 
                                       style="width: 100%; background: transparent; border: none; border-bottom: 1px solid var(--glass-border); padding: 15px 0; color: var(--ivory); font-size: 1.1rem; outline: none; transition: var(--transition-royal);"
                                       onfocus="this.style.borderBottomColor='var(--gold)';"
                                       onblur="this.style.borderBottomColor='var(--glass-border)';">
                            </div>
                            <div>
                                <label style="display: block; color: var(--gold); font-size: 0.7rem; text-transform: uppercase; letter-spacing: 3px; font-weight: 800; margin-bottom: 15px;">Global Email</label>
                                <input type="email" name="email" required placeholder="contact@vault.com" 
                                       style="width: 100%; background: transparent; border: none; border-bottom: 1px solid var(--glass-border); padding: 15px 0; color: var(--ivory); font-size: 1.1rem; outline: none; transition: var(--transition-royal);"
                                       onfocus="this.style.borderBottomColor='var(--gold)';"
                                       onblur="this.style.borderBottomColor='var(--glass-border)';">
                            </div>
                        </div>

                        <div style="margin-bottom: 40px;">
                            <label style="display: block; color: var(--gold); font-size: 0.7rem; text-transform: uppercase; letter-spacing: 3px; font-weight: 800; margin-bottom: 15px;">Inquiry Subject</label>
                            <input type="text" name="subject" required placeholder="The purpose of your contact" 
                                   style="width: 100%; background: transparent; border: none; border-bottom: 1px solid var(--glass-border); padding: 15px 0; color: var(--ivory); font-size: 1.1rem; outline: none; transition: var(--transition-royal);"
                                   onfocus="this.style.borderBottomColor='var(--gold)';"
                                   onblur="this.style.borderBottomColor='var(--glass-border)';">
                        </div>

                        <div style="margin-bottom: 60px;">
                            <label style="display: block; color: var(--gold); font-size: 0.7rem; text-transform: uppercase; letter-spacing: 3px; font-weight: 800; margin-bottom: 15px;">Message Details</label>
                            <textarea name="message" required placeholder="Describe your request to our curation team..."
                                      style="width: 100%; background: transparent; border: none; border-bottom: 1px solid var(--glass-border); padding: 15px 0; color: var(--ivory); font-size: 1.1rem; outline: none; min-height: 120px; resize: none; transition: var(--transition-royal);"
                                      onfocus="this.style.borderBottomColor='var(--gold)';"
                                      onblur="this.style.borderBottomColor='var(--glass-border)';"></textarea>
                        </div>

                        <div style="text-align: right;">
                            <button type="submit" name="submit_contact" class="btn-gold" style="width: 250px; padding: 25px; border-radius: 50px; cursor: pointer; text-align: center;">Send Inquiry</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
