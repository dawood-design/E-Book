<?php
/**
 * Vault Recovery - OTP Initialization v1.0
 */
require_once 'includes/db_connect.php';
require_once 'includes/role_definitions.php';

$message = "";
$is_error = false;
$otp_sent = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email'] ?? '');

    if (empty($email)) {
        $message = "Please provide your registered Gmail address.";
        $is_error = true;
    } else {
        try {
            // Check if user exists and is Admin (as per user request focusing on Admin)
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user) {
                // Generate 6-digit OTP
                $otp = sprintf("%06d", mt_rand(1, 999999));
                $expiry = date('Y-m-d H:i:s', strtotime('+10 minutes'));

                // Save OTP to database
                $update = $pdo->prepare("UPDATE users SET otp = ?, otp_expiry = ? WHERE id = ?");
                $update->execute([$otp, $expiry, $user['id']]);

                // In a real system, we would use PHPMailer here.
                // For this demo, we'll store it in a session and show a "Simulated" notification.
                $_SESSION['recovery_email'] = $email;
                $_SESSION['last_otp'] = $otp; // ONLY FOR DEMO PURPOSES
                
                $otp_sent = true;
                header("Location: verify_otp.php");
                exit();
            } else {
                $message = "This identity is not recognized in our vault.";
                $is_error = true;
            }
        } catch (Exception $e) {
            $message = "Security breach: " . $e->getMessage();
            $is_error = true;
        }
    }
}
?>

<?php require_once 'includes/header.php'; ?>

<section class="section-padding" style="background: radial-gradient(circle at 50% 50%, #0a0a0c 0%, #050505 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding-top: 150px;">
    
    <div class="container" style="max-width: 500px; width: 100%;">
        
        <div class="lux-title fade-up active" style="text-align: center; margin-bottom: 50px;">
            <p style="color: var(--gold); letter-spacing: 5px; font-size: 0.7rem; margin-bottom: 15px; font-weight: 800;">IDENTITY RECOVERY</p>
            <h2 style="font-size: 3rem; font-family: var(--font-serif);">Lost <span style="color: var(--gold); font-style: italic;">Passkey.</span></h2>
        </div>

        <?php if ($message): ?>
            <div class="glass-card" style="padding: 20px; text-align: center; border-color: <?php echo $is_error ? '#ff4d4d' : 'var(--gold)'; ?>; margin-bottom: 30px; border-radius: 15px;">
                <p style="color: <?php echo $is_error ? '#ff4d4d' : 'var(--gold)'; ?>; font-size: 0.85rem; font-weight: 600;"><?php echo $message; ?></p>
            </div>
        <?php endif; ?>

        <div class="glass-card fade-up active" style="padding: 60px; border-radius: 40px; position: relative; overflow: hidden;">
            <i class="fas fa-satellite-dish" style="position: absolute; top: -20px; right: -20px; font-size: 8rem; color: var(--gold); opacity: 0.03; transform: rotate(15deg);"></i>

            <p style="color: var(--text-dim); text-align: center; font-size: 0.85rem; margin-bottom: 40px; line-height: 1.6;">
                Enter your registered Gmail to receive a one-time passkey (OTP) for identity verification.
            </p>

            <form method="POST" action="forgot_password.php">
                <div style="margin-bottom: 40px;">
                    <label style="display: block; color: var(--gold); font-size: 0.65rem; text-transform: uppercase; letter-spacing: 3px; font-weight: 800; margin-bottom: 12px;">Registered Gmail</label>
                    <div style="position: relative;">
                        <i class="fas fa-envelope" style="position: absolute; left: 0; top: 15px; color: var(--gold); opacity: 0.5;"></i>
                        <input type="email" name="email" required placeholder="admin@gmail.com" 
                               style="width: 100%; background: transparent; border: none; border-bottom: 1px solid var(--glass-border); padding: 15px 0 15px 35px; color: var(--ivory); font-size: 1rem; outline: none; transition: var(--transition-royal);">
                    </div>
                </div>

                <button type="submit" class="btn-gold" style="width: 100%; padding: 22px; border-radius: 50px; cursor: pointer; text-align: center; margin-bottom: 30px;">Request OTP</button>
                
                <div style="text-align: center;">
                    <a href="login.php" style="color: var(--text-dim); text-decoration: none; font-size: 0.75rem; letter-spacing: 1px;">Return to Gateway</a>
                </div>
            </form>
        </div>

    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
