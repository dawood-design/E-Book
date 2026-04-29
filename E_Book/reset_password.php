<?php
/**
 * Vault Recovery - Password Reset v1.0
 */
require_once 'includes/db_connect.php';
require_once 'includes/role_definitions.php';

if (!isset($_SESSION['otp_verified']) || $_SESSION['otp_verified'] !== true) {
    header("Location: forgot_password.php");
    exit();
}

$message = "";
$is_error = false;
$email = $_SESSION['recovery_email'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($new_password) || strlen($new_password) < 6) {
        $message = "Please choose a stronger passkey (min 6 characters).";
        $is_error = true;
    } elseif ($new_password !== $confirm_password) {
        $message = "Passkey mismatch. Please verify.";
        $is_error = true;
    } else {
        try {
            $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);
            
            // Update password and clear OTP
            $stmt = $pdo->prepare("UPDATE users SET password_hash = ?, otp = NULL, otp_expiry = NULL WHERE email = ?");
            if ($stmt->execute([$hashed_password, $email])) {
                // SUCCESS: Identity secured
                unset($_SESSION['otp_verified']);
                unset($_SESSION['recovery_email']);
                unset($_SESSION['last_otp']);
                
                header("Location: login.php?resetted=1");
                exit();
            } else {
                $message = "Update failure. Contact system support.";
                $is_error = true;
            }
        } catch (Exception $e) {
            $message = "Registry Breach: " . $e->getMessage();
            $is_error = true;
        }
    }
}
?>

<?php require_once 'includes/header.php'; ?>

<section class="section-padding" style="background: radial-gradient(circle at 50% 50%, #0a0a0c 0%, #050505 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding-top: 150px;">
    
    <div class="container" style="max-width: 500px; width: 100%;">
        
        <div class="lux-title fade-up active" style="text-align: center; margin-bottom: 50px;">
            <p style="color: var(--gold); letter-spacing: 5px; font-size: 0.7rem; margin-bottom: 15px; font-weight: 800;">IDENTITY SECURITY</p>
            <h2 style="font-size: 3rem; font-family: var(--font-serif);">Re-Key <span style="color: var(--gold); font-style: italic;">Vault.</span></h2>
        </div>

        <?php if ($message): ?>
            <div class="glass-card" style="padding: 20px; text-align: center; border-color: <?php echo $is_error ? '#ff4d4d' : 'var(--gold)'; ?>; margin-bottom: 30px; border-radius: 15px;">
                <p style="color: <?php echo $is_error ? '#ff4d4d' : 'var(--gold)'; ?>; font-size: 0.85rem; font-weight: 600;"><?php echo $message; ?></p>
            </div>
        <?php endif; ?>

        <div class="glass-card fade-up active" style="padding: 60px; border-radius: 40px; position: relative; overflow: hidden;">
            <form method="POST" action="reset_password.php">
                <div style="margin-bottom: 30px;">
                    <label style="display: block; color: var(--gold); font-size: 0.65rem; text-transform: uppercase; letter-spacing: 3px; font-weight: 800; margin-bottom: 12px;">New Vault Passkey</label>
                    <div style="position: relative;">
                        <i class="fas fa-lock" style="position: absolute; left: 0; top: 15px; color: var(--gold); opacity: 0.5;"></i>
                        <input type="password" name="new_password" required placeholder="••••••••" 
                               style="width: 100%; background: transparent; border: none; border-bottom: 1px solid var(--glass-border); padding: 15px 0 15px 35px; color: var(--ivory); font-size: 1rem; outline: none; transition: var(--transition-royal);">
                    </div>
                </div>

                <div style="margin-bottom: 40px;">
                    <label style="display: block; color: var(--gold); font-size: 0.65rem; text-transform: uppercase; letter-spacing: 3px; font-weight: 800; margin-bottom: 12px;">Confirm New Passkey</label>
                    <div style="position: relative;">
                        <i class="fas fa-lock-open" style="position: absolute; left: 0; top: 15px; color: var(--gold); opacity: 0.5;"></i>
                        <input type="password" name="confirm_password" required placeholder="••••••••" 
                               style="width: 100%; background: transparent; border: none; border-bottom: 1px solid var(--glass-border); padding: 15px 0 15px 35px; color: var(--ivory); font-size: 1rem; outline: none; transition: var(--transition-royal);">
                    </div>
                </div>

                <button type="submit" class="btn-gold" style="width: 100%; padding: 22px; border-radius: 50px; cursor: pointer; text-align: center;">Secure New Identity</button>
            </form>
        </div>

    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
