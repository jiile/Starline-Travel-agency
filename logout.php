<?php
// Description: This file logs terms the user out of the system.

session_start(); // Start the current session
session_unset(); // Clear all session data
session_destroy(); // Destroy the session completely

// Redirect to the login page
header("Location: login.php");
exit();
?>