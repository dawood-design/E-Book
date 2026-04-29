<?php
/**
 * Cinematic Login - Luxury Gateway v10.0
 * 
 * Logic Overview:
 * 1. Handle Role Selection (Admin, Registered User, Guest).
 * 2. If Guest: Initialize session with provided name.
 * 3. If Registered/Admin: Verify vault credentials against DB.
 * 4. Authorize session and redirect based on Identity.
 */
require_once 'includes/db_connect.php'; // Database bridge
require_once 'includes/role_definitions.php';

$message = "";
$is_error = false;

// LOGIC: Display contextual identity messages
if (isset($_GET['registered']) && $_GET['registered'] == 1) {
    $message = "Your identity has been successfully initialized in the vault. Please login.";
} elseif (isset($_GET['error']) && $_GET['error'] == 'guest_restriction') {
    $message = "You must be a Registered User or Admin to acquire archives.";
    $is_error = true;
} elseif (isset($_GET['error']) && $_GET['error'] == 'unauthorized') {
    $message = "Administrative clearance required for this sector.";
    $is_error = true;
} elseif (isset($_GET['resetted']) && $_GET['resetted'] == 1) {
    $message = "Your vault passkey has been successfully re-keyed. Please login.";
}

// LOGIC: Process authentication attempt
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $selected_role = $_POST['selected_role'] ?? 'User';
    $redirect = $_GET['redirect'] ?? 'index.php';

    if ($selected_role === 'Guest') {
        $guest_name = trim($_POST['guest_name'] ?? '');
        if (empty($guest_name)) {
            $message = "Please provide your Guest name.";
            $is_error = true;
        } else {
            // AUTH SUCCESS: Initialize Guest session
            $_SESSION['username'] = $guest_name;
            // No user_id or user_role means Guest in our system
            header("Location: " . $redirect);
            exit();
        }
    } else {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        // Check for missing credentials
        if (empty($email) || empty($password)) {
            $message = "Please provide your vault credentials.";
            $is_error = true;
        } else {
            try {
                // STEP 1: Fetch user record
                $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
                $stmt->execute([$email]);
                $user = $stmt->fetch();

                // STEP 2: Securely verify the passkey hash
                if ($user && password_verify($password, $user['password_hash'])) {
                    // Optional Check: Ensure the user role matches the selected role for clarity
                    // (But we honor the DB role regardless for security)
                    
                    // AUTH SUCCESS: Initialize high-security session
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['user_email'] = $user['email'];
                    $_SESSION['user_role'] = $user['role']; 
                    
                    header("Location: " . $redirect);
                    exit();
                } else {
                    $message = "Invalid identity credentials. Access denied.";
                    $is_error = true;
                }
            } catch (Exception $e) {
                $message = "Security breach: " . $e->getMessage();
                $is_error = true;
            }
        }
    }
}
?>

<?php require_once 'includes/header.php'; ?>

<section class="section-padding" style="background: radial-gradient(circle at 50% 50%, #0a0a0c 0%, #050505 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding-top: 150px;">
    
    <div class="container" style="max-width: 500px; width: 100%;">
        
        <div class="lux-title fade-up active" style="text-align: center; margin-bottom: 50px;">
            <p style="color: var(--gold); letter-spacing: 5px; font-size: 0.7rem; margin-bottom: 15px; font-weight: 800;">SECURE ACCESS</p>
            <h2 style="font-size: 3rem; font-family: var(--font-serif);">Vault <span style="color: var(--gold); font-style: italic;">Login.</span></h2>
        </div>

        <?php if ($message): ?>
            <div class="glass-card" style="padding: 20px; text-align: center; border-color: <?php echo $is_error ? '#ff4d4d' : 'var(--gold)'; ?>; margin-bottom: 30px; border-radius: 15px;">
                <p style="color: <?php echo $is_error ? '#ff4d4d' : 'var(--gold)'; ?>; font-size: 0.85rem; font-weight: 600;"><?php echo $message; ?></p>
            </div>
        <?php endif; ?>

        <div class="glass-card fade-up active" style="padding: 50px; border-radius: 40px; position: relative; overflow: hidden;">
            <i class="fas fa-shield-alt" style="position: absolute; top: -20px; right: -20px; font-size: 8rem; color: var(--gold); opacity: 0.03; transform: rotate(15deg);"></i>

            <form method="POST" action="login.php" id="loginForm">
                
                <!-- Role Selector -->
                <div style="margin-bottom: 40px;">
                    <label style="display: block; color: var(--gold); font-size: 0.65rem; text-transform: uppercase; letter-spacing: 3px; font-weight: 800; margin-bottom: 20px; text-align: center;">Choose Persona</label>
                    <div style="display: flex; gap: 10px; justify-content: center;">
                        <label class="role-opt">
                            <input type="radio" name="selected_role" value="Admin" onchange="toggleFields('Admin')">
                            <span>Admin</span>
                        </label>
                        <label class="role-opt">
                            <input type="radio" name="selected_role" value="User" checked onchange="toggleFields('User')">
                            <span>User</span>
                        </label>
                        <label class="role-opt">
                            <input type="radio" name="selected_role" value="Guest" onchange="toggleFields('Guest')">
                            <span>Guest</span>
                        </label>
                    </div>
                </div>

                <style>
                    .role-opt { cursor: pointer; position: relative; }
                    .role-opt input { display: none; }
                    .role-opt span {
                        padding: 10px 20px;
                        border: 1px solid var(--glass-border);
                        border-radius: 30px;
                        color: var(--text-dim);
                        font-size: 0.7rem;
                        font-weight: 700;
                        transition: all 0.3s ease;
                        display: block;
                    }
                    .role-opt input:checked + span {
                        background: var(--gold);
                        color: var(--midnight);
                        border-color: var(--gold);
                        box-shadow: 0 5px 15px var(--gold-glow);
                    }
                </style>

                <!-- Registered / Admin Fields -->
                <div id="credentials-fields">
                    <div style="margin-bottom: 30px;">
                        <label style="display: block; color: var(--gold); font-size: 0.65rem; text-transform: uppercase; letter-spacing: 3px; font-weight: 800; margin-bottom: 12px;">Global Identity (Email)</label>
                        <div style="position: relative;">
                            <i class="fas fa-envelope" style="position: absolute; left: 0; top: 15px; color: var(--gold); opacity: 0.5;"></i>
                            <input type="email" name="email" id="email_input" placeholder="yourname@ebook.com" 
                                   style="width: 100%; background: transparent; border: none; border-bottom: 1px solid var(--glass-border); padding: 15px 0 15px 35px; color: var(--ivory); font-size: 1rem; outline: none; transition: var(--transition-royal);">
                        </div>
                    </div>

                    <div style="margin-bottom: 40px;">
                        <label style="display: block; color: var(--gold); font-size: 0.65rem; text-transform: uppercase; letter-spacing: 3px; font-weight: 800; margin-bottom: 12px;">Vault Passkey</label>
                        <div style="position: relative;">
                            <i class="fas fa-lock" style="position: absolute; left: 0; top: 15px; color: var(--gold); opacity: 0.5;"></i>
                            <input type="password" name="password" id="password_input" placeholder="••••••••" 
                                   style="width: 100%; background: transparent; border: none; border-bottom: 1px solid var(--glass-border); padding: 15px 0 15px 35px; color: var(--ivory); font-size: 1rem; outline: none; transition: var(--transition-royal);">
                        </div>
                    </div>
                </div>

                <!-- Guest Fields -->
                <div id="guest-fields" style="display: none;">
                    <div style="margin-bottom: 40px;">
                        <label style="display: block; color: var(--gold); font-size: 0.65rem; text-transform: uppercase; letter-spacing: 3px; font-weight: 800; margin-bottom: 12px;">Your Name (Guest Identity)</label>
                        <div style="position: relative;">
                            <i class="fas fa-user-astronaut" style="position: absolute; left: 0; top: 15px; color: var(--gold); opacity: 0.5;"></i>
                            <input type="text" name="guest_name" id="guest_name_input" placeholder="Enter your name" 
                                   style="width: 100%; background: transparent; border: none; border-bottom: 1px solid var(--glass-border); padding: 15px 0 15px 35px; color: var(--ivory); font-size: 1rem; outline: none; transition: var(--transition-royal);">
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-gold" style="width: 100%; padding: 22px; border-radius: 50px; cursor: pointer; text-align: center; margin-bottom: 30px;">Initialize Access</button>
                
                <div style="text-align: center; display: flex; justify-content: space-between; align-items: center;">
                    <a href="forgot_password.php" style="color: var(--text-dim); text-decoration: none; font-size: 0.75rem; letter-spacing: 1px;">Lost Passkey?</a>
                    <a href="register.php" style="color: var(--gold); text-decoration: none; font-size: 0.75rem; font-weight: 800; letter-spacing: 1px;">Create Identity</a>
                </div>
            </form>
        </div>

        <script>
            function toggleFields(role) {
                const creds = document.getElementById('credentials-fields');
                const guest = document.getElementById('guest-fields');
                const emailIn = document.getElementById('email_input');
                const passIn = document.getElementById('password_input');
                const guestIn = document.getElementById('guest_name_input');

                if (role === 'Guest') {
                    creds.style.display = 'none';
                    guest.style.display = 'block';
                    emailIn.required = false;
                    passIn.required = false;
                    guestIn.required = true;
                } else {
                    creds.style.display = 'block';
                    guest.style.display = 'none';
                    emailIn.required = true;
                    passIn.required = true;
                    guestIn.required = false;
                }
            }
        </script>

        <div style="text-align: center; margin-top: 40px; opacity: 0.5;">
            <p style="font-size: 0.65rem; letter-spacing: 2px;">SECURE BIO-LINK ENCRYPTED PORTAL</p>
        </div>

    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
