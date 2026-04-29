<?php
/**
 * Cinematic Registration - Identity Initialization v9.0
 * 
 * Logic Overview:
 * 1. Collect and sanitize new user identity data.
 * 2. Ensure identity uniqueness (Email check).
 * 3. Securely hash passkeys using BCRYPT before storage.
 * 4. Register new identity in the 'users' matrix and redirect to login.
 */
require_once 'includes/db_connect.php'; // Database access

$message = "";
$is_error = false;

// LOGIC: Process new identity creation
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // STEP 1: Basic validation - Check if fields are empty
    if (empty($username) || empty($email) || empty($password)) {
        $message = "All fields are required to initialize identity.";
        $is_error = true;
    } 
    // STEP 2: Password Complexity Check
    elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/', $password)) {
        $message = "Security Protocol Denied: Password must be at least 8 characters long, include uppercase, lowercase, a number, and a special character.";
        $is_error = true;
    }
    // STEP 3: Passkey verification - Ensure passwords match
    elseif ($password !== $confirm_password) {
        $message = "Passkey mismatch. Please verify your credentials.";
        $is_error = true;
    } else {
        try {
            // STEP 4: Identity Uniqueness - Check if email is already registered
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetchColumn() > 0) {
                $message = "This identity (email) is already active in our vault.";
                $is_error = true;
            } else {
                // STEP 5: Encryption - Hash the password for secure storage
                $password_hash = password_hash($password, PASSWORD_BCRYPT);
                
                // STEP 6: Persistence - Store new user record
                $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash, role) VALUES (?, ?, ?, 'User')");
                if ($stmt->execute([$username, $email, $password_hash])) {
                    // SUCCESS: Route to login gateway
                    header("Location: login.php?registered=1");
                    exit();
                } else {
                    $message = "Initialization failed. Please contact system admin.";
                    $is_error = true;
                }
            }
        } catch (Exception $e) {
            // SYSTEM FAILURE: Log security/database exceptions
            $message = "Registry Error: " . $e->getMessage();
            $is_error = true;
        }
    }
}
?>

<?php require_once 'includes/header.php';     // Visual shell ?>

<section class="section-padding" style="background: radial-gradient(circle at 50% 50%, #0a0a0c 0%, #050505 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding-top: 150px;">
    <style>
        .suggestion-chip {
            display: inline-block;
            padding: 4px 12px;
            margin: 4px 2px;
            background: rgba(212, 175, 55, 0.05);
            border: 1px solid rgba(212, 175, 55, 0.3);
            border-radius: 20px;
            cursor: pointer;
            color: var(--gold);
            font-size: 0.75rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            backdrop-filter: blur(5px);
        }
        .suggestion-chip:hover {
            background: var(--gold);
            color: #000;
            border-color: var(--gold);
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(212, 175, 55, 0.3);
        }
    </style>
    
    <div class="container" style="max-width: 500px; width: 100%;">
        
        <div class="lux-title fade-up active" style="text-align: center; margin-bottom: 50px;">
            <p style="color: var(--gold); letter-spacing: 5px; font-size: 0.7rem; margin-bottom: 15px; font-weight: 800;">IDENTITY CREATION</p>
            <h2 style="font-size: 3rem; font-family: var(--font-serif);">Vault <span style="color: var(--gold); font-style: italic;">Register.</span></h2>
        </div>

        <?php if ($is_error && $message): ?>
            <div class="glass-card" style="padding: 20px; text-align: center; border-color: #ff4d4d; margin-bottom: 30px; border-radius: 15px;">
                <p style="color: #ff4d4d; font-size: 0.85rem; font-weight: 600;"><?php echo $message; ?></p>
            </div>
        <?php endif; ?>

        <div class="glass-card fade-up active" style="padding: 60px; border-radius: 40px; position: relative; overflow: hidden;">
            <!-- Subtle 3D Key Icon Background -->
            <i class="fas fa-user-plus" style="position: absolute; top: -20px; right: -20px; font-size: 8rem; color: var(--gold); opacity: 0.03; transform: rotate(15deg);"></i>

            <form method="POST" action="register.php">
                <div style="margin-bottom: 30px;">
                    <label style="display: block; color: var(--gold); font-size: 0.65rem; text-transform: uppercase; letter-spacing: 3px; font-weight: 800; margin-bottom: 12px;">Full Name</label>
                    <div style="position: relative;">
                        <i class="fas fa-user" style="position: absolute; left: 0; top: 15px; color: var(--gold); opacity: 0.5;"></i>
                        <input type="text" name="username" required placeholder="Alexander Hamilton" 
                               style="width: 100%; background: transparent; border: none; border-bottom: 1px solid var(--glass-border); padding: 15px 0 15px 35px; color: var(--ivory); font-size: 1rem; outline: none; transition: var(--transition-royal);"
                               onfocus="this.style.borderBottomColor='var(--gold)';"
                               onblur="this.style.borderBottomColor='var(--glass-border)';"
                               value="<?php echo htmlspecialchars($username ?? ''); ?>">
                    </div>
                </div>

                <div style="margin-bottom: 30px;">
                    <label style="display: block; color: var(--gold); font-size: 0.65rem; text-transform: uppercase; letter-spacing: 3px; font-weight: 800; margin-bottom: 12px;">Email Identity</label>
                    <div style="position: relative;">
                        <i class="fas fa-envelope" style="position: absolute; left: 0; top: 15px; color: var(--gold); opacity: 0.5;"></i>
                        <input type="email" name="email" id="email-input" required placeholder="yourname@bookvibe.com" 
                               style="width: 100%; background: transparent; border: none; border-bottom: 1px solid var(--glass-border); padding: 15px 0 15px 35px; color: var(--ivory); font-size: 1rem; outline: none; transition: var(--transition-royal);"
                               onfocus="this.style.borderBottomColor='var(--gold)';"
                               onblur="this.style.borderBottomColor='var(--glass-border)';"
                               value="<?php echo htmlspecialchars($email ?? ''); ?>">
                    </div>
                    <div id="email-feedback" style="margin-top: 10px; font-size: 0.75rem; display: none;"></div>
                </div>

                <div style="margin-bottom: 30px;">
                    <label style="display: block; color: var(--gold); font-size: 0.65rem; text-transform: uppercase; letter-spacing: 3px; font-weight: 800; margin-bottom: 12px;">Vault Passkey</label>
                    <div style="position: relative;">
                        <i class="fas fa-lock" style="position: absolute; left: 0; top: 15px; color: var(--gold); opacity: 0.5;"></i>
                        <input type="password" name="password" id="password-input" required placeholder="••••••••" 
                               style="width: 100%; background: transparent; border: none; border-bottom: 1px solid var(--glass-border); padding: 15px 0 15px 35px; color: var(--ivory); font-size: 1rem; outline: none; transition: var(--transition-royal);"
                               onfocus="this.style.borderBottomColor='var(--gold)';"
                               onblur="this.style.borderBottomColor='var(--glass-border)';"
                               minlength="8">
                    </div>
                    <div id="password-feedback" style="margin-top: 10px; font-size: 0.75rem; color: var(--text-dim);">
                        <p id="req-length" style="margin: 2px 0;">• Minimum 8 characters</p>
                        <p id="req-upper" style="margin: 2px 0;">• One uppercase letter</p>
                        <p id="req-lower" style="margin: 2px 0;">• One lowercase letter</p>
                        <p id="req-number" style="margin: 2px 0;">• One number</p>
                        <p id="req-special" style="margin: 2px 0;">• One special character</p>
                    </div>
                </div>

                <div style="margin-bottom: 40px;">
                    <label style="display: block; color: var(--gold); font-size: 0.65rem; text-transform: uppercase; letter-spacing: 3px; font-weight: 800; margin-bottom: 12px;">Confirm Passkey</label>
                    <div style="position: relative;">
                        <i class="fas fa-lock-open" style="position: absolute; left: 0; top: 15px; color: var(--gold); opacity: 0.5;"></i>
                        <input type="password" name="confirm_password" required placeholder="••••••••" 
                               style="width: 100%; background: transparent; border: none; border-bottom: 1px solid var(--glass-border); padding: 15px 0 15px 35px; color: var(--ivory); font-size: 1rem; outline: none; transition: var(--transition-royal);"
                               onfocus="this.style.borderBottomColor='var(--gold)';"
                               onblur="this.style.borderBottomColor='var(--glass-border)';"
                               minlength="6">
                    </div>
                </div>

                <button type="submit" class="btn-gold" style="width: 100%; padding: 22px; border-radius: 50px; cursor: pointer; text-align: center; margin-bottom: 30px;">Initialize Identity</button>
                
                <div style="text-align: center;">
                    <p style="color: var(--text-dim); font-size: 0.75rem; letter-spacing: 1px;">Already have an identity? <a href="login.php" style="color: var(--gold); text-decoration: none; font-weight: 800;">Return to Vault</a></p>
                </div>
            </form>
        </div>

        <div style="text-align: center; margin-top: 40px; opacity: 0.5;">
            <p style="font-size: 0.65rem; letter-spacing: 2px;">SECURE BIO-LINK ENCRYPTED PORTAL</p>
        </div>

    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const emailInput = document.getElementById('email-input');
    const emailFeedback = document.getElementById('email-feedback');
    const passwordInput = document.getElementById('password-input');
    
    // PHP variables for validation styles
    const gold = 'var(--gold)';
    const dim = 'var(--text-dim)';
    const red = '#ff4d4d';

    // Password Validation Logic
    passwordInput.addEventListener('input', function() {
        const val = this.value;
        const requirements = {
            'req-length': val.length >= 8,
            'req-upper': /[A-Z]/.test(val),
            'req-lower': /[a-z]/.test(val),
            'req-number': /[0-9]/.test(val),
            'req-special': /[@$!%*?&]/.test(val)
        };

        for (const [id, met] of Object.entries(requirements)) {
            const el = document.getElementById(id);
            if (met) {
                el.style.color = gold;
                el.innerHTML = '✔ ' + el.innerText.replace('✔ ', '').replace('✖ ', '');
            } else {
                el.style.color = dim;
                el.innerHTML = '• ' + el.innerText.replace('✔ ', '').replace('✖ ', '');
            }
        }
    });

    // Email Uniqueness Check Logic
    emailInput.addEventListener('blur', function() {
        const email = this.value.trim();
        if (email.length < 5 || !email.includes('@')) return;

        const formData = new FormData();
        formData.append('email', email);

        fetch('check_email.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.exists) {
                emailFeedback.style.display = 'block';
                emailFeedback.style.color = red;
                let html = 'This email is already in our vault. Try these instead:<br><div style="margin-top:5px;">';
                data.suggestions.forEach(suggestion => {
                    html += `<span class="suggestion-chip" onclick="applySuggestion('${suggestion}')" style="display:inline-block; padding: 4px 10px; margin: 2px; background: rgba(212, 175, 55, 0.1); border: 1px solid var(--gold); border-radius: 15px; cursor: pointer; color: var(--gold); font-size: 0.7rem;">${suggestion}</span>`;
                });
                html += '</div>';
                emailFeedback.innerHTML = html;
            } else {
                emailFeedback.style.display = 'none';
            }
        })
        .catch(err => console.error('Error checking email:', err));
    });
});

function applySuggestion(email) {
    document.getElementById('email-input').value = email;
    document.getElementById('email-feedback').style.display = 'none';
}
</script>

<?php require_once 'includes/footer.php'; ?>
