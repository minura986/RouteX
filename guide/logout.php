<?php
// Start the session
session_start();

// Destroy all session data
session_destroy();

// Redirect to the login page or homepage after logout
header("Location: login.php"); // Change "login.php" to your login or home page
exit();
?>
