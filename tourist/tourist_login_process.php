<?php
include('../db/db.php');
session_start();

if (isset($_POST['login'])) {
    $gmail = $_POST['gmail'];
    $password = $_POST['password'];

    // Check if inputs are not empty
    if (empty($gmail) || empty($password)) {
        echo "Please enter both email and password.";
        exit;
    }

    // Use prepared statements to prevent SQL injection
    $stmt = $conn->prepare("SELECT * FROM tourist WHERE gmail = ?");
    $stmt->bind_param("s", $gmail);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        // Verify password
        if (password_verify($password, $row['password'])) {
            // Set session variables
            $_SESSION['touristid'] = $row['touristid']; // Corrected from tourist_id to touristid
            $_SESSION['firstName'] = $row['firstName'];
            $_SESSION['lastName'] = $row['lastName'];

            // Redirect to dashboard
            header("Location: index.php");
            exit; // Always use exit after header redirect
        } else {
            echo "Invalid password.";
            exit;
        }
    } else {
        echo "No tourist found with this email.";;
        exit;
    }
}
?>
