<?php
session_start();
if (!isset($_SESSION['admin_username'])) {
    header("Location: login.php");
    exit();
}

include('../db/db.php');

if (isset($_GET['id'])) {
    $touristId = $_GET['id'];

    // SQL to delete a record
    $sql = "DELETE FROM tourist WHERE touristid = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $touristId);

    if ($stmt->execute()) {
        $_SESSION['message'] = "Tourist deleted successfully.";
        header("Location: manage_tourists.php"); // Redirect back to the Manage Tourists page
    } else {
        $_SESSION['message'] = "Error deleting tourist: " . $conn->error;
        header("Location: manage_tourists.php"); // Redirect back to the Manage Tourists page
    }

    $stmt->close();
} else {
    $_SESSION['message'] = "Invalid request.";
    header("Location: manage_tourists.php"); // Redirect back to the Manage Tourists page
}

$conn->close();
?>
 