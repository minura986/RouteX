<?php
session_start();

// Destroy the session.
session_destroy();

// Redirect to the login page or homepage after logout
header("Location: login.php");
exit();
?>
