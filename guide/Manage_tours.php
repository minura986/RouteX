<?php
session_start();
if (!isset($_SESSION['guideid'])) {
    header("Location: login.php");
    exit();
}

include('../db/db.php');

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Get the guide's ID from the session
$guideid = $_SESSION['guideid'];

// Handle the status update functionality for both "Pending" and "Complete" buttons
if (isset($_POST['update_status'])) {
    $booking_id = $_POST['booking_id'];
    $new_status = $_POST['new_status'];

    // Update the booking status in the database
    $sql_update = "UPDATE booking SET status = ? WHERE booking_id = ?";
    $stmt_update = $conn->prepare($sql_update);
    $stmt_update->bind_param('si', $new_status, $booking_id);
    $stmt_update->execute();
}

// Fetch all bookings related to the logged-in guide
$sql = "SELECT 
            booking.booking_id, 
            booking.total_price AS total_price, 
            booking.booking_date, 
            tourist.firstName AS tourist_first, 
            tourist.lastName AS tourist_last,
            booking.status
        FROM booking
        LEFT JOIN tourist ON booking.touristid = tourist.touristid
        WHERE booking.guideid = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $guideid);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <!-- (head content omitted for brevity) -->
</head>
<body>

    <!-- Navbar -->
    <?php include('navbar.php'); ?>

    <div class="container mt-4">

        <!-- Main Content -->
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Manage Tours</h5>
            </div>
        </div>

        <!-- Table for Displaying Bookings -->
        <div class="table-data">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Bookings</h5>
                    <table class="table table-hover">
                        <thead class="thead-light">
                            <tr>
                                <th scope="col">Booking ID</th>
                                <th scope="col">Tourist Name</th>
                                <th scope="col">Total Price</th>
                                <th scope="col">Booking Date</th>
                                <th scope="col">Status</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) { ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row['booking_id']); ?></td>
                                        <td><?php echo htmlspecialchars($row['tourist_first'] . " " . $row['tourist_last']); ?></td>
                                        <td><?php echo "$" . number_format($row['total_price'], 2); ?></td>
                                        <td><?php echo htmlspecialchars($row['booking_date']); ?></td>
                                        <td><?php echo htmlspecialchars($row['status']); ?></td>
                                        <td>
                                            <form method="POST">
                                                <input type="hidden" name="booking_id" value="<?php echo $row['booking_id']; ?>">
                                                <!-- Button for setting status to Pending -->
                                                <button type="submit" name="new_status" value="pending" class="btn btn-warning btn-sm" <?php echo ($row['status'] == 'pending') ? 'disabled' : ''; ?>>
                                                    Set as Pending
                                                </button>
                                                <!-- Button for setting status to Completed -->
                                                <button type="submit" name="new_status" value="completed" class="btn btn-success btn-sm" <?php echo ($row['status'] == 'completed') ? 'disabled' : ''; ?>>
                                                    Set as Complete
                                                </button>
                                                <!-- Hidden input to trigger update -->
                                                <input type="hidden" name="update_status" value="1">
                                            </form>
                                        </td>
                                    </tr>
                                <?php }
                            } else { ?>
                                <tr>
                                    <td colspan="6" class="text-center">No bookings found.</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
    </div>
    
    <!-- (JS scripts omitted for brevity) -->
</body>
</html>
