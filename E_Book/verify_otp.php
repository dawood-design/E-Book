<?php
/**
 * Vault Recovery - OTP Verification v1.0
 */
require_once 'includes/db_connect.php';
require_once 'includes/role_definitions.php';

$message = "";
$is_error = false;
$email = $_SESSION['recovery_email'] ?? '';

// For demo purposes, we show the OTP in a subtle way or in session
$mock_otp = $_SESSION['last_otp'] ?? '';

if (empty($email)) {
    header("Location: forgot_password.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $entered_otp = trim($_POST['otp'] ?? '');

    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND otp = ? AND otp_expiry > NOW()");
        $stmt->execute([$email, $entered_otp]);
        $user = $stmt->fetch();

        if ($user) {
            // SUCCESS: Identity verified
            $_SESSION['otp_verified'] = true;
            header("Location: reset_password.php");
            exit();
        } else {
            $message = "Invalid or expired OTP. Please check your signal.";
            $is_error = true;
        }
    } catch (Exception $e) {
        $message = "Verification system failure.";
        $is_error = true;
    }
}
?>

<?php require_once 'includes/header.php'; ?>

<section class="section-padding" style="background: radial-gradient(circle at 50% 50%, #0a0a0c 0%, #050505 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding-top: 150px;">
    
    <div class="container" style="max-width: 500px; width: 100%;">
        
        <div class="lux-title fade-up active" style="text-align: center; margin-bottom: 50px;">
            <p style="color: var(--gold); letter-spacing: 5px; font-size: 0.7rem; margin-bottom: 15px; font-weight: 800;">VERIFICATION REQUIRED</p>
            <h2 style="font-size: 3rem; font-family: var(--font-serif);">Identify <span style="color: var(--gold); font-style: italic;">Vault.</span></h2>
        </div>

        <?php if ($message): ?>
            <div class="glass-card" style="padding: 20px; text-align: center; border-color: <?php echo $is_error ? '#ff4d4d' : 'var(--gold)'; ?>; margin-bottom: 30px; border-radius: 15px;">
                <p style="color: <?php echo $is_error ? '#ff4d4d' : 'var(--gold)'; ?>; font-size: 0.85rem; font-weight: 600;"><?php echo $message; ?></p>
            </div>
        <?php endif; ?>

        <!-- MOCK EMAIL NOTIFICATION (For Project Demo) -->
        <div class="glass-card" style="padding: 15px; background: rgba(212, 175, 55, 0.05); border-color: var(--gold-glow); margin-bottom: 30px; border-radius: 12px; text-align: center;">
            <p style="font-size: 0.75rem; color: var(--gold);">
                <i class="fas fa-info-circle"></i> [SYSTEM MOCK]: OTP sent to <?php echo htmlspecialchars($email); ?>: 
                <strong style="letter-spacing: 2px;"><?php echo $mock_otp; ?></strong>
            </p>
        </div>

        <div class="glass-card fade-up active" style="padding: 60px; border-radius: 40px; position: relative; overflow: hidden;">
            <form method="POST" action="verify_otp.php">
                <div style="margin-bottom: 40px;">
                    <label style="display: block; color: var(--gold); font-size: 0.65rem; text-transform: uppercase; letter-spacing: 3px; font-weight: 800; margin-bottom: 12px;">Enter 6-Digit Passkey</label>
                    <div style="position: relative;">
                        <i class="fas fa-key" style="position: absolute; left: 0; top: 15px; color: var(--gold); opacity: 0.5;"></i>
                        <input type="text" name="otp" required placeholder="000000" maxlength="6"
                               style="width: 100%; background: transparent; border: none; border-bottom: 1px solid var(--glass-border); padding: 15px 0 15px 35px; color: var(--ivory); font-size: 1.5rem; letter-spacing: 10px; outline: none; transition: var(--transition-royal);">
                    </div>
                </div>

                <button type="submit" class="btn-gold" style="width: 100%; padding: 22px; border-radius: 50px; cursor: pointer; text-align: center; margin-bottom: 30px;">Verify Identity</button>
                
                <div style="text-align: center;">
                    <p style="color: var(--text-dim); font-size: 0.75rem;">Didn't receive it? <a href="forgot_password.php" style="color: var(--gold); text-decoration: none;">Resend Signal</a></p>
                </div>
            </form>
        </div>

    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
