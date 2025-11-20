<?php
session_start(); // Start session to access the cart

// Include database connection
include '../db/db.php';

// Retrieve total price from the query string
$totalPrice = isset($_GET['total_price']) ? $_GET['total_price'] : 0;

// Check if the request is a POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve payment information
    $name = $_POST['name'];
    $email = $_POST['email'];
    $cardNumber = $_POST['cardNumber'];
    $expiryDate = $_POST['expiryDate'];
    $cvv = $_POST['cvv'];
    
    // Assuming payment is successful, process the booking
    
    // Get tourist ID from the session or other means
    $touristid = $_SESSION['touristid']; // Adjust based on your session logic
    
    // Loop through the cart items to get guideid and vehicleId
    foreach ($_SESSION['cart'] as $item) {
        $guideid = isset($item['guideid']) ? $item['guideid'] : null;
        $vehicleId = isset($item['ad_id']) && !isset($item['guideid']) ? $item['ad_id'] : null;
        
        // Insert booking details into the booking table
        $sql = "INSERT INTO booking (touristid, guideid, vehicleId, total_price, payment_status) 
                VALUES (?, ?, ?, ?, 'Completed')";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iiid", $touristid, $guideid, $vehicleId, $totalPrice);
        $stmt->execute();
    }
    
    // Clear the cart after successful booking
    unset($_SESSION['cart']);
    
    // Redirect to confirmation page
    header('Location: confirmation.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>

    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/style.css" rel="stylesheet">

    <style>
        .checkout-container {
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

<div class="checkout-container">
    <h2>Checkout</h2>

    <h3>Total Price: $<?php echo number_format($totalPrice, 2); ?></h3>

    <h3 class="text-center my-4">Payment Information</h3>
    <form action="checkout.php" method="post">
        <input type="hidden" name="total_price" value="<?php echo $totalPrice; ?>"> 
        <div class="form-group">
            <label for="name">Full Name</label>
            <input type="text" class="form-control" id="name" name="name" required>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" class="form-control" id="email" name="email" required>
        </div>
        <div class="form-group">
            <label for="cardNumber">Credit Card Number</label>
            <input type="text" class="form-control" id="cardNumber" name="cardNumber" required>
        </div>
        <div class="form-group">
            <label for="expiryDate">Expiry Date</label>
            <input type="month" class="form-control" id="expiryDate" name="expiryDate" required>
        </div>
        <div class="form-group">
            <label for="cvv">CVV</label>
            <input type="text" class="form-control" id="cvv" name="cvv" required>
        </div>

        <div class="text-center mt-4">
            <button type="submit" class="btn btn-success">Proceed to Pay</button>
        </div>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>

<script src="../js/main.js"></script>

</body>
</html>
