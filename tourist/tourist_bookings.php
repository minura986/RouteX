<?php
// Include session and database connection
session_start();
include('../db/db.php');

// Ensure the tourist is logged in
if (!isset($_SESSION['touristid'])) {
    header('Location: login.php');
    exit;
}

$touristid = $_SESSION['touristid'];

// Fetch tourist's basic info
$sql = "SELECT * FROM tourist WHERE touristid = '$touristid'";
$result = mysqli_query($conn, $sql);
if ($result && mysqli_num_rows($result) > 0) {
    $tourist = mysqli_fetch_assoc($result);
} else {
    echo "Tourist information not available.";
    exit;
}

// Fetch tourist's bookings
$sql = "SELECT booking.*, guide.firstName AS guide_first, guide.lastName AS guide_last, vehicle.vehicleNumber 
        FROM booking 
        LEFT JOIN guide ON booking.guideid = guide.guideid
        LEFT JOIN vehicle ON booking.vehicleId = vehicle.vehicleId
        WHERE booking.touristid = '$touristid'";
$booking_result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <title>Tourist Bookings</title>
    <style>
        .profile-pic {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 50%;
        }
        .dashboard-card {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <?php include('../Header/navbar.php'); ?>

    <!-- Dashboard Content -->
    <div class="container mt-5">
        <h2 class="mb-4 text-center">Your Bookings, <?php echo $tourist['firstName']; ?>!</h2>

        <div class="row">
            <!-- Profile Section -->
            <div class="col-md-4">
                <div class="card">
                    <div class="text-center mb-4">
                        <?php 
                        // Check if the tourist has uploaded a profile image
                        if (!empty($tourist['profileImage'])) {
                            $profileImagePath = '../uploads/' . $tourist['profileImage']; 
                        } else {
                            $profileImagePath = '../uploads/default-profile.png'; // Default image if no profile image is uploaded
                        }
                        ?>
                        <img src="<?php echo $profileImagePath; ?>" alt="Profile Image" class="profile-pic" id="profile-pic">
                    </div>
                    
                    <div class="card-body text-center">
                        <h5 class="card-title"><?php echo $tourist['firstName'] . ' ' . $tourist['lastName']; ?></h5>
                        <p class="card-text">From: <?php echo $tourist['country']; ?></p>
                        <p class="card-text">Gender: <?php echo $tourist['gender']; ?></p>
                        <p class="card-text">Email: <?php echo $tourist['gmail']; ?></p>
                        <p class="card-text">Phone: <?php echo $tourist['phoneNumber']; ?></p>
                        <a href="tourist_profile.php" class="btn btn-primary">View Profile</a>
                    </div>
                </div>
            </div>

            <!-- Bookings Section -->
            <div class="col-md-8">
                <h4 class="mb-3">Your Bookings</h4>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Booking ID</th>
                            <th>Guide</th>
                            <th>Vehicle</th>
                            <th>Total Price</th>
                            <th>Booking Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($booking_result && mysqli_num_rows($booking_result) > 0) {
                            while ($row = mysqli_fetch_assoc($booking_result)) {
                                echo "<tr>";
                                echo "<td>" . $row['booking_id'] . "</td>";
                                echo "<td>" . ($row['guide_first'] ? $row['guide_first'] . " " . $row['guide_last'] : 'No Guide') . "</td>";
                                echo "<td>" . ($row['vehicleNumber'] ? $row['vehicleNumber'] : 'No Vehicle') . "</td>";
                                echo "<td>$" . number_format($row['total_price'], 2) . "</td>";
                                echo "<td>" . $row['booking_date'] . "</td>";

                                // Status handling with isset() to avoid warnings
                                echo "<td>" . (isset($row['status']) ? $row['status'] : 'N/A') . "</td>";

                                echo "<td>
                                        <a href='view_booking.php?id=" . $row['booking_id'] . "' class='btn btn-primary btn-sm'>View</a>
                                        <a href='cancel_booking.php?id=" . $row['booking_id'] . "' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure you want to cancel this booking?\")'>Cancel</a>
                                      </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='7' class='text-center'>You have no bookings.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
// Close the database connection
mysqli_close($conn);
?>
