<?php
/**
 * Admin Access Security - Vault Guardian v5.0
 * 
 * Logic Overview:
 * 1. Session Audit: Ensures the session is initialized before conducting identity checks.
 * 2. Identity Verification: Validates that the 'user_id' exists and the 'user_role' is 
 *    explicitly 'Admin'.
 * 3. Security Enforcement: Redirects unauthorized access attempts to the login gateway 
 *    with a specific 'unauthorized' status flag.
 * 4. Atomic Protection: Prevents execution of administrative scripts for non-elite users.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// LOGIC: High-security gatekeeper condition
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'Admin') {
    // Redirect to secure login gateway
    header("Location: ../login.php?error=unauthorized");
    exit();
}
?>
