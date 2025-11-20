<?php
// Include database connection file
include '../db/db.php';

// Handle delete request
if (isset($_GET['delete_id'])) {
    $vehicleIdToDelete = $_GET['delete_id'];
    
    // Check if there are any bookings for this vehicle
    $checkBookingsQuery = "SELECT COUNT(*) as count FROM booking WHERE vehicleId='$vehicleIdToDelete'";
    $result = mysqli_query($conn, $checkBookingsQuery);
    $count = mysqli_fetch_assoc($result)['count'];
    
    if ($count > 0) {
        // If there are bookings, show an error message
        echo "<script>alert('Cannot delete vehicle. It has associated bookings.');</script>";
    } else {
        // If no bookings, delete the vehicle
        $deleteQuery = "DELETE FROM vehicle WHERE vehicleId='$vehicleIdToDelete'";
        if (mysqli_query($conn, $deleteQuery)) {
            header("Location: vehicles.php"); // Redirect after deletion
            exit();
        } else {
            echo "Error deleting record: " . mysqli_error($conn);
        }
    }
}

// Fetch vehicles from the database
$query = "SELECT * FROM vehicle";
$result = mysqli_query($conn, $query);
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
    
    <title>Manage Vehicles</title>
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
                <h1>Manage Vehicles</h1>
                <ul class="breadcrumb">
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><i class='bx bx-chevron-right'></i></li>
                    <li><a class="active" href="#">Manage Vehicles</a></li>
                </ul>
            </div>
        </div>
        <div class="button-container">
            <a href="add_vehicle.php"><button class="btn">Add New Vehicle</button></a>
        </div>
        <!-- Vehicles Table -->
        <div class="table-data">
            <div class="order">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Vehicle Number</th>
                            <th>Vehicle Module</th>
                            <th>Location</th>
                            <th>Owner Name</th>
                            <th>Phone Number</th>
                            <th>Price</th>
                            <th>Image</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>";
                                echo "<td>" . $row['vehicleId'] . "</td>";
                                echo "<td>" . $row['vehicleNumber'] . "</td>";
                                echo "<td>" . $row['vehicleModule'] . "</td>";
                                echo "<td>" . $row['location'] . "</td>";
                                echo "<td>" . $row['ownerName'] . "</td>";
                                echo "<td>" . $row['ownerPhoneNumber'] . "</td>";
                                echo "<td>$" . number_format($row['price'], 2) . "</td>"; // Display price with 2 decimals
                                echo "<td><img src='uploads/" . $row['vehicleImage'] . "' alt='Vehicle Image' width='100'></td>";
                                echo "<td>
                                        <div class='action-buttons'>
                                            <a href='edit_vehicle.php?vehicleId=" . $row['vehicleId'] . "'><button class='manage-button'>Manage</button></a>
                                            <a href='vehicles.php?delete_id=" . $row['vehicleId'] . "' onclick='return confirm(\"Are you sure you want to delete this vehicle?\")'><button class='delete-button'>Delete</button></a>
                                        </div>
                                      </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='9'>No vehicles found</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
        
    </main>
</section>

<!-- Include your custom JS if any -->
<script src="script.js"></script>

</body>
</html>

<?php
mysqli_close($conn);
?>
