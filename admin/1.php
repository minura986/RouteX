<?php
session_start();
if (!isset($_SESSION['admin_username'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/styles.css">
    <title>Admin Dashboard</title>
</head>
<body>
    <div class="container">
        <h2>Admin Dashboard</h2>
        <ul>
            <li><a href="manage_tourists.php">Manage Tourists</a></li>
            <li><a href="manage_guides.php">Manage Guides</a></li>
            <li><a href="manage_vehicles.php">Manage Vehicles</a></li>
        </ul>
        <a href="logout.php">Logout</a>
    </div>
</body>
</html>
