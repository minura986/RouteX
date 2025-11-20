<?php
// Include database connection
include '../db/db.php';

// Check if the 'id' parameter is set in the URL
if (isset($_GET['id'])) {
    // Get the guide ID from the URL
    $guideId = $_GET['id'];

    // Prepare the SQL delete statement
    $sql = "DELETE FROM guide WHERE guideid = ?";

    // Prepare and bind
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("i", $guideId); // "i" indicates that guideId is an integer

        // Execute the statement
        if ($stmt->execute()) {
            // Redirect back to the manage guide page with a success message
            header("Location: manage_guide.php?message=Guide deleted successfully.");
            exit();
        } else {
            // Handle error case
            echo "Error deleting guide: " . $stmt->error;
        }

        // Close the statement
        $stmt->close();
    } else {
        // Handle preparation error
        echo "Error preparing statement: " . $conn->error;
    }
} else {
    // Handle case where 'id' is not set
    echo "No guide ID specified.";
}

// Close the database connection
$conn->close();
?>
