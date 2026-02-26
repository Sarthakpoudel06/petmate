<?php
// Start the session so we can access it
session_start();

// Unset all session variables
$_SESSION = array();

// Destroy the session completely
session_destroy();

// Redirect the user to the homepage
header("location: index.php");
exit;
?>