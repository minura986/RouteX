<?php
include '../db/db.php';

if (isset($_GET['id']) && isset($_GET['action'])) {
    $id = $_GET['id'];
    $action = $_GET['action'];

    if ($action == 'approve') {
        $sql = "UPDATE guide SET isVerified = 1 WHERE guideid = $id";
    } else if ($action == 'unapprove') {
        $sql = "UPDATE guide SET isVerified = 0 WHERE guideid = $id";
    }

    if ($conn->query($sql) === TRUE) {
        header("Location: manage_guide.php");  // Redirect back to the manage page
    } else {
        echo "Error updating record: " . $conn->error;
    }
}

$conn->close();
?>
