<?php
/**
 * Role Intelligence System - Identity Matrix v1.0
 * 
 * Logic Overview:
 * 1. Admin: Highest clearance, full access to management and vault.
 * 2. Registered User: Active identity in the vault, can order and view history.
 * 3. Guest: Unregistered identity, browsing restricted content.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Checks if current identity has Administrative clearance.
 */
function isAdmin() {
    return isset($_SESSION['user_role']) && strcasecmp($_SESSION['user_role'], 'Admin') === 0;
}

/**
 * Checks if current identity is a Registered Citizen of the vault.
 */
function isRegisteredUser() {
    return isset($_SESSION['user_id']) && isset($_SESSION['user_role']) && strcasecmp($_SESSION['user_role'], 'User') === 0;
}

/**
 * Checks if current identity is an Unregistered Guest.
 */
function isGuest() {
    return !isset($_SESSION['user_id']);
}

/**
 * Returns the human-readable Role Identity string.
 */
function getCurrentRoleName() {
    if (isAdmin()) return "Admin";
    if (isRegisteredUser()) return "User";
    return "Guest";
}
?>
