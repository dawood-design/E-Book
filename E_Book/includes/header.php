<?php
/**
 * Cinematic Global Header - Visual Shell v8.0
 * 
 * Logic Overview:
 * 1. Define high-fidelity HTML5 structural metadata and premium external assets (FontAwesome).
 * 2. Navigation Logic: Dynamically highlights active menu items using basename($_SERVER['PHP_SELF']).
 * 3. Authorization Logic: Renders 'Admin Panel' access specifically for verified administrative identities.
 * 4. Session Logic: Real-time cart badge count reflecting the user's current acquisition selection.
 * 5. Identity Context: Displays current user profile or a secure login gateway.
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Book | Premium Digital Archive</title>
    <!-- Premium Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/all.min.css">
    <!-- Main Style -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
    <!-- External Style -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>style.css">
</head>
<body>
    <?php require_once __DIR__ . '/role_definitions.php'; ?>

    <!-- Cinematic Splash Screen (Instagram-like App Opening) -->
    <style>
        #global-splash-screen {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: #050505;
            z-index: 999999;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: opacity 0.8s ease-in-out, visibility 0.8s ease-in-out;
        }

        #global-splash-screen.hidden {
            opacity: 0;
            visibility: hidden;
        }

        .splash-logo-container {
            display: flex;
            align-items: center;
            gap: 20px;
            animation: splashPulse 2s cubic-bezier(0.4, 0, 0.2, 1) forwards;
        }

        .splash-icon {
            width: 80px;
            height: 80px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .splash-icon .ring {
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 20px;
            border: 3px solid transparent;
            background-image: linear-gradient(#050505, #050505), linear-gradient(135deg, var(--gold), transparent, var(--gold));
            background-origin: border-box;
            background-clip: padding-box, border-box;
            animation: splashRingPulse 1.5s infinite alternate;
        }

        .splash-icon .inner {
            position: relative;
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #FFEDB3 0%, var(--gold) 50%, #8A6D26 100%);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 30px var(--gold-glow);
            overflow: hidden;
        }
        
        .splash-icon .inner span {
            color: var(--midnight-deep);
            font-family: var(--font-serif);
            font-size: 2.5rem;
            font-weight: 900;
            line-height: 1;
        }

        .splash-text {
            color: var(--gold);
            font-family: var(--font-serif);
            font-size: 3rem;
            font-weight: 900;
            letter-spacing: 3px;
        }

        @keyframes splashPulse {
            0% { transform: scale(0.8); opacity: 0; }
            40% { transform: scale(1.05); opacity: 1; }
            100% { transform: scale(1); opacity: 1; }
        }

        @keyframes splashRingPulse {
            0% { transform: scale(1); box-shadow: 0 0 0px var(--gold-glow); }
            100% { transform: scale(1.1); box-shadow: 0 0 30px var(--gold-glow); }
        }

        /* Role Identity Styles */
        .role-badge {
            font-size: 0.6rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: 800;
            padding: 4px 10px;
            border-radius: 20px;
            margin-bottom: 5px;
            display: inline-block;
        }
        .role-admin { background: rgba(255, 77, 77, 0.1); color: #ff4d4d; border: 1px solid rgba(255, 77, 77, 0.3); }
        .role-user { background: rgba(212, 175, 55, 0.1); color: var(--gold); border: 1px solid var(--gold-glow); }
        .role-guest { background: rgba(255, 255, 255, 0.05); color: var(--text-dim); border: 1px solid var(--glass-border); }
    </style>

    <div id="global-splash-screen">
        <div class="splash-logo-container">
            <div class="splash-icon">
                <div class="ring"></div>
                <div class="inner">
                    <span>E</span>
                </div>
            </div>
            <div class="splash-text">BOOK</div>
        </div>
    </div>

    <script>
        // Logic: Ensures the cinematic splash screen mimics a smooth app launch
        document.addEventListener("DOMContentLoaded", function() {
            // Check if the splash screen has already been shown in this continuous session
            if (!sessionStorage.getItem('splashShown')) {
                // First time visit - Display animation for 1.8 seconds (Reduced for better UX)
                setTimeout(() => {
                    document.getElementById('global-splash-screen').classList.add('hidden');
                    sessionStorage.setItem('splashShown', 'true'); // Flag as shown
                }, 1800); 
            } else {
                // Already shown, hide immediately to avoid annoying the user on every link click
                document.getElementById('global-splash-screen').style.display = 'none';
            }
        });
    </script>

    <header class="glass-nav" style="padding: 15px 60px;">
        <a href="<?php echo BASE_URL; ?>index.php" style="text-decoration: none; display: flex; align-items: center; gap: 15px;">
            <style>
                .premium-logo-icon {
                    position: relative;
                    width: 45px;
                    height: 45px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    perspective: 1000px;
                }
                .premium-logo-icon .ring {
                    position: absolute;
                    width: 100%;
                    height: 100%;
                    border-radius: 12px;
                    border: 2px solid transparent;
                    background-image: linear-gradient(var(--midnight), var(--midnight)), linear-gradient(135deg, var(--gold), transparent, var(--gold));
                    background-origin: border-box;
                    background-clip: padding-box, border-box;
                    animation: pulse-ring 3s infinite alternate;
                }
                .premium-logo-icon .inner {
                    position: relative;
                    width: 32px;
                    height: 32px;
                    background: linear-gradient(135deg, #FFEDB3 0%, var(--gold) 50%, #8A6D26 100%);
                    border-radius: 8px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    box-shadow: 0 0 15px var(--gold-glow);
                    z-index: 2;
                    overflow: hidden;
                }
                .premium-logo-icon .inner::after {
                    content: '';
                    position: absolute;
                    top: -50%;
                    left: -50%;
                    width: 200%;
                    height: 200%;
                    background: linear-gradient(to right, transparent, rgba(255,255,255,0.4), transparent);
                    transform: rotate(45deg) translate(-50%, -50%);
                    animation: shimmer-logo 4s infinite;
                }
                @keyframes pulse-ring {
                    0% { transform: scale(1); box-shadow: 0 0 0px var(--gold-glow); }
                    100% { transform: scale(1.08); box-shadow: 0 0 15px var(--gold-glow); }
                }
                @keyframes shimmer-logo {
                    0% { transform: translateX(-100%) rotate(45deg); }
                    100% { transform: translateX(100%) rotate(45deg); }
                }
            </style>
            <div class="premium-logo-icon">
                <div class="ring"></div>
                <div class="inner">
                    <span style="color: var(--midnight-deep); font-family: var(--font-serif); font-size: 1.6rem; font-weight: 900; position: relative; z-index: 3; line-height: 1;">E</span>
                </div>
            </div>
            <div class="logo" style="color: var(--gold); font-family: var(--font-serif); font-size: 1.8rem; font-weight: 900; letter-spacing: 2px;">
                BOOK
            </div>
        </a>

        <nav>
            <ul class="nav-links" style="align-items: center;">
                <li><a href="<?php echo BASE_URL; ?>index.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">Home</a></li>
                <li><a href="<?php echo BASE_URL; ?>collection.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'collection.php' ? 'active' : ''; ?>">Library</a></li>
                <li><a href="<?php echo BASE_URL; ?>feedback.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'feedback.php' ? 'active' : ''; ?>">Feedback</a></li>
                <li><a href="<?php echo BASE_URL; ?>author.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'author.php' ? 'active' : ''; ?>">Author</a></li>
                
                <?php if(isAdmin()): ?>
                    <li><a href="<?php echo BASE_URL; ?>admin/dashboard.php" style="color: #ff4d4d;" class="<?php echo strpos($_SERVER['PHP_SELF'], 'admin/') !== false ? 'active' : ''; ?>">Admin Panel</a></li>
                <?php endif; ?>

                <?php if(!isGuest()): ?>
                    <li><a href="<?php echo BASE_URL; ?>orders.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'orders.php' ? 'active' : ''; ?>">Orders</a></li>
                <?php endif; ?>
                
                <li style="position: relative;">
                    <a href="<?php echo BASE_URL; ?>cart.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'cart.php' ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px;">
                        Cart
                        <?php if(isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
                            <span class="gold-badge" style="position: static; transform: none;"><?php echo count($_SESSION['cart']); ?></span>
                        <?php endif; ?>
                    </a>
                </li>

                <li style="display: flex; align-items: center; gap: 20px; margin-left: 20px; border-left: 1px solid var(--glass-border); padding-left: 20px;">
                    <div style="text-align: right;">
                        <span class="role-badge <?php 
                            if(isAdmin()) echo 'role-admin'; 
                            elseif(isRegisteredUser()) echo 'role-user'; 
                            else echo 'role-guest'; 
                        ?>">
                            <?php echo getCurrentRoleName(); ?>
                        </span>
                        <p style="color: var(--ivory); font-size: 0.8rem; font-weight: 600; margin: 0;">
                            <?php 
                                if(isset($_SESSION['username'])) {
                                    echo htmlspecialchars($_SESSION['username']);
                                } else {
                                    echo 'Welcome, Guest';
                                }
                            ?>
                        </p>
                    </div>
                    <?php if(isGuest()): ?>
                        <a href="<?php echo BASE_URL; ?>login.php" class="btn-gold" style="padding: 10px 20px; font-size: 0.6rem; border-radius: 12px;">Login</a>
                    <?php else: ?>
                        <a href="<?php echo BASE_URL; ?>logout.php" class="btn-outline" style="padding: 10px 20px; font-size: 0.6rem; border-radius: 12px;">Logout</a>
                    <?php endif; ?>
                </li>
            </ul>
        </nav>
    </header>

    <!-- Page Content Starts -->
