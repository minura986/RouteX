<?php
// Include database connection
include '../db/db.php';

// Fetch guide information using email from query string
if (isset($_GET['guideEmail'])) {
    $guideEmail = $_GET['guideEmail'];

    // Fetch guide details
    $sql = "SELECT guideid, firstName, lastName FROM guide WHERE gmail = '$guideEmail'";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $guide = $result->fetch_assoc();
    } else {
        echo "Guide not found.";
        exit;
    }
} else {
    echo "No guide selected.";
    exit;
}

// Handle form submission to make a booking
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve form inputs
    $touristId = $_POST['touristId']; // You will need to fetch and pass the tourist ID (via session or hidden input)
    $guideId = $_POST['guideId'];
    $bookingDate = $_POST['bookingDate'];
    $startTime = $_POST['startTime'];
    $endTime = $_POST['endTime'];

    // Insert the booking into the database
    $sql = "INSERT INTO booking (touristid, guideid, bookingDate, startTime, endTime, status) 
            VALUES ('$touristId', '$guideId', '$bookingDate', '$startTime', '$endTime', 'Pending')";

    if ($conn->query($sql) === TRUE) {
        echo "Booking successful!";
        // Optionally, redirect to a confirmation page
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <title>Book Guide</title>
</head>
<body>

<div class="container mt-5">
    <h2>Book Guide: <?php echo $guide['firstName'] . " " . $guide['lastName']; ?></h2>
    
    <form method="POST" action="">
        <input type="hidden" name="guideId" value="<?php echo $guide['guideid']; ?>">
        <!-- Replace with actual tourist ID (e.g., from session) -->
        <input type="hidden" name="touristId" value="1"> 

        <div class="form-group">
            <label for="bookingDate">Booking Date:</label>
            <input type="date" class="form-control" id="bookingDate" name="bookingDate" required>
        </div>

        <div class="form-group">
            <label for="startTime">Start Time:</label>
            <input type="time" class="form-control" id="startTime" name="startTime" required>
        </div>

        <div class="form-group">
            <label for="endTime">End Time:</label>
            <input type="time" class="form-control" id="endTime" name="endTime" required>
        </div>

        <button type="submit" class="btn btn-primary">Confirm Booking</button>
    </form>
</div>

</body>
</html>
