<?php
session_start(); // Start session to handle cart

// Include database connection
include '../db/db.php';

// Check if vehicleNumber is passed via GET method
if (isset($_GET['vehicleNumber'])) {
    $vehicleNumber = $_GET['vehicleNumber'];

    // Prepare and execute query to fetch vehicle details
    $sql = "SELECT * FROM vehicle WHERE vehicleNumber = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $vehicleNumber);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if vehicle is found
    if ($result->num_rows > 0) {
        $vehicle = $result->fetch_assoc();
    } else {
        echo "Vehicle not found.";
        exit();
    }

    // If user clicks the "Add to Cart" button
    if (isset($_GET['action']) && $_GET['action'] === 'add_to_cart') {
        // Initialize cart if not set
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        // Check if the vehicle is already in the cart
        if (!in_array($vehicle['vehicleId'], array_column($_SESSION['cart'], 'ad_id'))) {
            $_SESSION['cart'][] = ['ad_id' => $vehicle['vehicleId']]; // Add vehicle to the cart using vehicleId
        } else {
            echo "<script>alert('Vehicle is already in the cart!');</script>";
        }

        // Redirect to cart page after adding
        header('Location: cart.php');
        exit();
    }
} else {
    echo "Invalid request.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

    <!-- Customized CSS -->
    <link href="../css/style.css" rel="stylesheet">

    <title>Vehicle Details</title>
</head>
<body>

<?php include '../Header/navbar.php'; ?>

<section class="container-fluid py-5">
    <div class="container pt-5 pb-3">
        <div class="text-center mb-3 pb-3">
            <h6 class="text-primary text-uppercase" style="letter-spacing: 5px;">Vehicle Details</h6>
        </div>

        <div class="row">
            <div class="col-md-6">
                <img src="../admin/uploads/<?php echo htmlspecialchars($vehicle['vehicleImage']); ?>" alt="Vehicle Image" class="img-fluid rounded" style="width: 100%; height: auto; object-fit: cover;">
            </div>
            <div class="col-md-6">
                <div class="vehicle-details-container bg-white p-4 rounded shadow">
                    <p><strong>Vehicle Number:</strong> <?php echo htmlspecialchars($vehicle['vehicleNumber']); ?></p>
                    <p><strong>Vehicle Model:</strong> <?php echo htmlspecialchars($vehicle['vehicleModule']); ?></p>
                    <p><strong>Location:</strong> <?php echo htmlspecialchars($vehicle['location']); ?></p>
                    <p><strong>Owner Name:</strong> <?php echo htmlspecialchars($vehicle['ownerName']); ?></p>
                    <p><strong>Owner Phone Number:</strong> <?php echo htmlspecialchars($vehicle['ownerPhoneNumber']); ?></p>
                    <p><strong>Price:</strong> $<?php echo number_format($vehicle['price'], 2); ?></p>
                    <p><strong>Description:</strong> <?php echo htmlspecialchars($vehicle['description']); ?></p>

                    <a href="view_vehicle.php?vehicleNumber=<?php echo htmlspecialchars($vehicle['vehicleNumber']); ?>&action=add_to_cart" class="btn btn-primary">Add to Cart</a>
                    <a href="vehicle.php" class="btn btn-secondary">Back to Vehicle List</a>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="../js/main.js"></script>
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

<?php
// Close the database connection
$conn->close();
?>
