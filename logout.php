<?php
/**
 * Simple Logout System
 * Destroys admin session and redirects to login
 */
session_start();

// Clear all session variables
$_SESSION = array();

// Destroy the session
session_destroy();

// Redirect to login page
header('Location: admin_login.php');
exit;
?>
