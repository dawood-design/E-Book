<?php
/**
 * Identity Termination - Logout Utility v4.0
 * 
 * Logic Overview:
 * 1. Initialize the active session to prepare for termination.
 * 2. State Flushing: Uses 'session_unset()' to clear all current user variables (Email, Role, ID).
 * 3. Atomic Destruction: Uses 'session_destroy()' to permanently flush the session from the server vault.
 * 4. Secure Redirection: Diverts the user back to the 'Gateway Home' (index.php) to finalize the exit.
 */
session_start();
session_unset();
session_destroy();

header("Location: index.php");
exit();
?>
