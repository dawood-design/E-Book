<?php
/**
 * Admin: Identity Management - Registry Surveillance v2.0
 */
require_once '../includes/db_connect.php'; 
require_once '../includes/admin_check.php'; 
require_once '../includes/header.php';      

// LOGIC: Fetch all registered identities
$stmt = $pdo->query("SELECT id, username, email, role, created_at FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll();
?>

<section class="section-padding" style="background: radial-gradient(circle at 10% 10%, #0a0a0c 0%, #050505 100%); min-height: 100vh; padding-top: 150px;">
    <div class="container">
        
        <div class="lux-title fade-up active" style="text-align: left; margin-bottom: 60px;">
            <p style="color: var(--gold); letter-spacing: 5px; font-size: 0.7rem; margin-bottom: 15px; font-weight: 800;">SURVEILLANCE</p>
            <h2 style="font-size: 3.5rem; font-family: var(--font-serif);">Identity <span style="color: var(--gold); font-style: italic;">Registry.</span></h2>
            <div class="gold-bar" style="margin-left: 0; margin-top: 20px;"></div>
        </div>

        <div class="glass-card fade-up active" style="padding: 0; overflow: hidden; border-radius: 30px;">
            <table style="width: 100%; border-collapse: collapse; color: var(--ivory);">
                <thead style="background: rgba(255,255,255,0.03); border-bottom: 1px solid var(--glass-border);">
                    <tr>
                        <th style="padding: 30px 40px; text-align: left; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 2px;">Identity</th>
                        <th style="padding: 30px 40px; text-align: left; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 2px;">Global Email</th>
                        <th style="padding: 30px 40px; text-align: left; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 2px;">Clearance Role</th>
                        <th style="padding: 30px 40px; text-align: left; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 2px;">Registered On</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr style="border-bottom: 1px solid var(--glass-border); transition: var(--transition-royal);">
                            <td style="padding: 35px 40px;">
                                <div style="display: flex; align-items: center; gap: 15px;">
                                    <div style="width: 40px; height: 40px; background: rgba(212, 175, 55, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--gold);">
                                        <i class="fas fa-user-shield"></i>
                                    </div>
                                    <div>
                                        <p style="font-weight: 700; margin: 0;"><?php echo htmlspecialchars($user['username']); ?></p>
                                        <p style="font-size: 0.7rem; color: var(--text-dim); margin: 0;">UID: <?php echo $user['id']; ?></p>
                                    </div>
                                </div>
                            </td>
                            <td style="padding: 35px 40px; color: var(--gold); font-size: 0.9rem;">
                                <?php echo htmlspecialchars($user['email']); ?>
                            </td>
                            <td style="padding: 35px 40px;">
                                <span style="padding: 8px 15px; border-radius: 20px; font-size: 0.7rem; font-weight: 800; background: <?php echo $user['role'] == 'Admin' ? 'rgba(212, 175, 55, 0.2)' : 'rgba(255,255,255,0.05)'; ?>; border: 1px solid <?php echo $user['role'] == 'Admin' ? 'var(--gold)' : 'var(--glass-border)'; ?>; color: <?php echo $user['role'] == 'Admin' ? 'var(--gold)' : 'var(--text-dim)'; ?>;">
                                    <?php echo strtoupper($user['role']); ?>
                                </span>
                            </td>
                            <td style="padding: 35px 40px; color: var(--text-dim); font-size: 0.8rem;">
                                <?php echo date('M j, Y', strtotime($user['created_at'])); ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
