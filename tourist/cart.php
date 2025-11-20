<?php
session_start(); // Start the session to manage cart information

// Include database connection
include '../db/db.php';

// Initialize cart if not set
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle cart actions
if (isset($_GET['action'])) {
    if ($_GET['action'] === 'remove') {
        // Remove an item from the cart
        $ad_id = $_GET['ad_id'];
        $_SESSION['cart'] = array_filter($_SESSION['cart'], function ($item) use ($ad_id) {
            return $item['ad_id'] != $ad_id; // Keep items that don't match the ad_id
        });
    }
}

// Retrieve cart items for display
$cartItems = $_SESSION['cart'];

// Initialize total price
$totalPrice = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Cart</title>

    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/style.css" rel="stylesheet">

    <style>
        .cart-container {
            max-width: 800px;
            margin: 40px auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 10px;
            background-color: #f9f9f9;
        }
    </style>
</head>
<body>

<?php include '../Header/navbar.php'; ?>

<div class="cart-container">
    <h2>My Cart</h2>

    <?php if (empty($cartItems)): ?>
        <p>Your cart is empty!</p>
    <?php else: ?>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Item Type</th>
                    <th>Details</th>
                    <th>Price</th> 
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cartItems as $item): ?>
                    <tr>
                        <td><?php echo isset($item['guideid']) && $item['guideid'] ? 'Tour' : 'Vehicle'; ?></td>
                        <td>
                            <?php
                            // Check if it's a tour or vehicle and fetch details
                            if (isset($item['guideid']) && $item['guideid']) {
                              
                                $adSql = "
                                    SELECT tour_ads.title, tour_ads.price, tour_ads.description, guide.firstName, guide.lastName
                                    FROM tour_ads
                                    JOIN guide ON tour_ads.guideid = guide.guideid
                                    WHERE tour_ads.ad_id = ?
                                ";
                                $adStmt = $conn->prepare($adSql);
                                $adStmt->bind_param("i", $item['ad_id']);
                                $adStmt->execute();
                                $adResult = $adStmt->get_result();
                                $ad = $adResult->fetch_assoc();
                                if ($ad) {
                                    echo "<strong>Title:</strong> " . htmlspecialchars($ad['title']) . "<br>";
                                    echo "<strong>Description:</strong> " . htmlspecialchars($ad['description']) . "<br>";
                                    echo "<strong>Guide:</strong> " . htmlspecialchars($ad['firstName']) . " " . htmlspecialchars($ad['lastName']) . "<br>";
                            
                                    $price = $ad['price'];
                                    echo "<strong>Price:</strong> $" . number_format($price, 2);
                                } else {
                                    echo "Tour details not found.";
                                    $price = 0;
                                }
                            } else {
                                // Fetch vehicle details using vehicleId from the session
                                $vehicleSql = "SELECT vehicleNumber, price FROM vehicle WHERE vehicleId = ?";
                                $vehicleStmt = $conn->prepare($vehicleSql);
                                $vehicleStmt->bind_param("i", $item['ad_id']); 
                                $vehicleStmt->execute();
                                $vehicleResult = $vehicleStmt->get_result();
                                $vehicle = $vehicleResult->fetch_assoc();
                                if ($vehicle) {
                                    echo "<strong>Vehicle Number:</strong> " . htmlspecialchars($vehicle['vehicleNumber']) . "<br>";

                                    $price = $vehicle['price'];
                                    echo "<strong>Price:</strong> $" . number_format($price, 2);
                                } else {
                                    echo "<strong>Vehicle Number:</strong> Not found<br>";
                                    echo "<strong>Price:</strong> Not available";
                                    $price = 0;
                                }
                            }
                            ?>
                        </td>
                        <td>$<?php echo number_format($price, 2); ?></td> 
                        <td>
                            <a href="cart.php?action=remove&ad_id=<?php echo $item['ad_id']; ?>" class="btn btn-danger">Remove</a>
                        </td>
                    </tr>
                    <?php
                       
                        $totalPrice += $price;
                    ?>
                <?php endforeach; ?>
            </tbody>
        </table>
        <div class="text-right">
            <h4>Total: $<?php echo number_format($totalPrice, 2); ?></h4> 
        </div>

        <!-- Proceed to Checkout Button -->
        <div class="text-center mt-4">
            <a href="checkout.php?total_price=<?php echo urlencode($totalPrice); ?>" class="btn btn-success">Proceed to Checkout</a>
        </div>

    <?php endif; ?>

</div>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>

<script src="../js/main.js"></script>

</body>
</html>

<?php

$conn->close();
?>
