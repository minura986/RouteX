<?php
session_start();
if (!isset($_SESSION['admin_username'])) {
    header("Location: login.php");
    exit();
}

include('../db/db.php');

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Fetch all bookings
$sql = "SELECT 
            booking.booking_id, 
            booking.total_price AS total_price, 
            booking.booking_date, 
            tourist.firstName AS tourist_first, 
            tourist.lastName AS tourist_last, 
            guide.firstName AS guide_first, 
            guide.lastName AS guide_last, 
            vehicle.vehicleNumber,
            booking.status
        FROM booking
        LEFT JOIN tourist ON booking.touristid = tourist.touristid
        LEFT JOIN guide ON booking.guideid = guide.guideid
        LEFT JOIN vehicle ON booking.vehicleId = vehicle.vehicleId";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Boxicons -->
    <link href='https://unpkg.com/boxicons@2.0.9/css/boxicons.min.css' rel='stylesheet'>
    <!-- My CSS -->
    <link rel="stylesheet" href="style.css">
    
    <title>Manage Orders</title>
</head>
<body>
  
            <!-- Navbar -->
 <?php include('Header/panel.php'); ?>
    <!-- CONTENT -->
    <section id="content">
    
        <!-- MAIN CONTENT -->
        <main>
            <div class="head-title">
                <div class="left">
                    <h1>Manage Orders</h1>
                    <ul class="breadcrumb">
                        <li>
                            <a href="dashboard.php">Dashboard</a>
                        </li>
                        <li><i class='bx bx-chevron-right'></i></li>
                        <li>
                            <a class="active" href="#">Manage Orders</a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="table-data">
                <div class="order">
                    <div class="head">
                        <h3>Orders</h3>
                    </div>
                    <table>
                        <thead>
                            <tr>
                                <th>Booking ID</th>
                                <th>Tourist Name</th>
                                <th>Guide Name</th>
                                <th>Vehicle Number</th>
                                <th>Total Price</th>
                                <th>Booking Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) { ?>
                                    <tr>
                                        <td><?php echo $row['booking_id']; ?></td>
                                        <td><?php echo $row['tourist_first'] . " " . $row['tourist_last']; ?></td>
                                        <td><?php echo $row['guide_first'] . " " . $row['guide_last']; ?></td>
                                        <td><?php echo $row['vehicleNumber']; ?></td>
                                        <td><?php echo "$" . number_format($row['total_price'], 2); ?></td>
                                        <td><?php echo $row['booking_date']; ?></td>
                                        <td><?php echo $row['status']; ?></td>
                                    </tr>
                                <?php }
                            } else { ?>
                                <tr>
                                    <td colspan="7">No orders found.</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
        <!-- MAIN CONTENT -->
    </section>
    <!-- CONTENT -->
    
</body>
</html>
