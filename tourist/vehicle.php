<?php
// Include database connection file
include '../db/db.php';

// Handle delete request
if (isset($_GET['delete_id'])) {
    $vehicleNumberToDelete = $_GET['delete_id'];
    $deleteQuery = "DELETE FROM vehicle WHERE vehicleNumber='$vehicleNumberToDelete'";
    if (mysqli_query($conn, $deleteQuery)) {
        header("Location: vehicles.php"); // Redirect after deletion
        exit();
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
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
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <!-- My CSS -->
    <link rel="stylesheet" href="../css/style.css">

    <title>Vehicles</title>
    <style>
        /* Add styles for the vehicle icons */
        .vehicle-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
            margin-top: 20px;
        }

        .vehicle-card {
            width: 200px; /* Adjust size as needed */
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 10px;
            text-align: center;
            transition: transform 0.2s;
        }

        .vehicle-card:hover {
            transform: scale(1.05);
        }

        .vehicle-icon {
            font-size: 30px; /* Extra-large icon size */
            color: #3498db; /* Color for the icon */
        }

        /* Style for vehicle images */
        .vehicle-image {
            width: 100%;
            height: auto;
            border-radius: 10px;
        }
    </style>
</head>
<body>
<?php include '../Header/navbar.php'; ?>


    <div class="container pt-5 pb-3">
        <div class="text-center mb-3 pb-3">
            <h6 class="text-primary text-uppercase" style="letter-spacing: 5px;">Vehicles</h6>
            <h1>Rent a Vehicle</h1>
        </div>
    <section id="content">
        <main>
            <div class="vehicle-container">
                <?php
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<div class='vehicle-card'>";
                        echo "<img src='../admin/uploads/" . $row['vehicleImage'] . "' alt='Vehicle Image' class='vehicle-image'>"; 
                        echo "<h2>" . $row['vehicleModule'] . "</h2>";
                        echo "<p>Location: " . $row['location'] . "</p>";
                        echo "<p>Price: $" . $row['price'] . "</p>";
                        echo "<a href='view_vehicle.php?vehicleNumber=" . $row['vehicleNumber'] . "' class='btn btn-primary mt-3'>View</a>";
                        echo "</div>";
                    }
                } else {
                    echo "<p>No vehicles found</p>";
                }

                mysqli_close($conn);
                ?>
            </div>
        </main>
    </section>

    <script src="../js/main.js"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
