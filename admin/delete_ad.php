<?php
session_start();
if (!isset($_SESSION['admin_username'])) {
    header("Location: login.php");
    exit();
}

include('../db/db.php');

if (isset($_GET['id'])) {
    $adId = $_GET['id'];

    // SQL to delete an ad
    $sql = "DELETE FROM tour_ads WHERE ad_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $adId); // 'i' specifies the type of the parameter (integer)

    if ($stmt->execute()) {
        $_SESSION['message'] = "Ad deleted successfully.";
    } else {
        $_SESSION['message'] = "Error deleting ad: " . $conn->error;
    }

    $stmt->close();
} else {
    $_SESSION['message'] = "Invalid request.";
}

header("Location: manage_guide_ads.php"); // Redirect back to the Manage Guide Ads page
$conn->close();
?>
