<?php
session_start();
if (!isset($_SESSION['admin_username'])) {
    header("Location: login.php");
    exit();
}

include('../db/db.php');

if (isset($_GET['id']) && isset($_GET['action'])) {
    $ad_id = $_GET['id'];
    $action = $_GET['action'];

    if ($action == 'approve') {
        $sql = "UPDATE tour_ads SET isVerified = 1 WHERE ad_id = $ad_id";
    } elseif ($action == 'unapprove') {
        $sql = "UPDATE tour_ads SET isVerified = 0 WHERE ad_id = $ad_id";
    }

    if ($conn->query($sql) === TRUE) {
        header("Location: manage_guide_ads.php");
    } else {
        echo "Error updating record: " . $conn->error;
    }
}

$conn->close();
?>
