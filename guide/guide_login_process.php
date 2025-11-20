<?php
include('../db/db.php');
session_start();

if (isset($_POST['login'])) {
    $gmail = mysqli_real_escape_string($conn, $_POST['gmail']); // Sanitize input
    $password = $_POST['password'];

    // Query to check if the guide exists by email
    $sql = "SELECT * FROM guide WHERE gmail='$gmail'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        // Verify password using password hashing
        if (password_verify($password, $row['password'])) {
            // Set session variables for guide
            $_SESSION['guideid'] = $row['guideid'];
            $_SESSION['firstName'] = $row['firstName'];
            $_SESSION['lastName'] = $row['lastName'];
            $_SESSION['gmail'] = $row['gmail'];

            // Redirect to the profile page after successful login
            header("Location: guide_dashboard.php");
            exit(); // Stop further execution
        } else {
            // Incorrect password
            echo "<script>alert('Invalid password. Please try again.'); window.location.href='login.php';</script>";
        }
    } else {
        // No guide found with this email
        echo "<script>alert('No guide found with this email. Please check and try again.'); window.location.href='login.php';</script>";
    }
}
?>
