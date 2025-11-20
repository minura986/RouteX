<?php
session_start(); // Start the session to store cart information

// Include database connection
include '../db/db.php';

// Check if guideEmail is passed via GET method
if (isset($_GET['guideEmail'])) {
    $guideEmail = $_GET['guideEmail'];

    // Prepare and execute query to fetch guide details
    $sql = "SELECT * FROM guide WHERE gmail = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $guideEmail);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if guide found
    if ($result->num_rows > 0) {
        $guide = $result->fetch_assoc();
    } else {
        echo "Guide not found.";
        exit();
    }

    // Fetch verified ads for the guide
    $guideId = $guide['guideid']; // Corrected variable name
    $adSql = "SELECT * FROM tour_ads WHERE guideid = ? AND isVerified = 1"; // Make sure the column name is consistent
    $adStmt = $conn->prepare($adSql);
    $adStmt->bind_param("i", $guideId);
    $adStmt->execute();
    $adResult = $adStmt->get_result();

    // If the user clicks the "Book Tour" button
    if (isset($_GET['action']) && $_GET['action'] === 'add_to_cart') {
        $ad_id = $_GET['ad_id']; // Get the tour ad ID

        // Initialize cart if not set
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        // Check if the tour is already in the cart
        if (!in_array($ad_id, array_column($_SESSION['cart'], 'ad_id'))) {
            $_SESSION['cart'][] = ['guideid' => $guideId, 'ad_id' => $ad_id]; // Add tour ad to the cart
        } else {
            echo "<script>alert('Tour is already in the cart!');</script>";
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

    <title>Guide Profile</title>
</head>
<body>

<?php include '../Header/navbar.php'; ?>

<section class="container-fluid py-5">
    <div class="container pt-5 pb-3">
        <div class="text-center mb-3 pb-3">
            <h6 class="text-primary text-uppercase" style="letter-spacing: 5px;">Guide Profile</h6>
            <h1><?php echo $guide['firstName'] . ' ' . $guide['lastName']; ?></h1>
        </div>

        <div class="row">
            <div class="col-lg-4 col-md-6">
                <img class="img-fluid w-100" style="width: 400px; height: 400px; object-fit: cover;" 
                     src="../guide/uploads/<?php echo $guide['profileImage']; ?>" alt="Profile Image">
            </div>
            <div class="col-lg-8 col-md-6">
                <div class="bg-white p-4">
                    <h5>Guide Information</h5>
                    <p><strong>Name:</strong> <?php echo $guide['firstName'] . ' ' . $guide['lastName']; ?></p>
                    <p><strong>Email:</strong> <?php echo $guide['gmail']; ?></p>
                    <p><strong>Phone Number:</strong> <?php echo $guide['phoneNumber']; ?></p>
                    <p><strong>Language:</strong> <?php echo $guide['language']; ?></p>
                    <p><strong>Country:</strong> <?php echo $guide['country']; ?></p>
                    <p><strong>Gender:</strong> <?php echo $guide['gender']; ?></p>
                    
                    <?php if ($guide['isVerified']): ?>
                        <p><strong>Status:</strong> <span class="badge badge-success">Verified</span></p>
                    <?php else: ?>
                        <p><strong>Status:</strong> <span class="badge badge-danger">Not Verified</span></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-12">
                <h5>Tour Ads</h5>
                <?php if ($adResult->num_rows > 0): ?>
                    <div class="row">
                        <?php while ($ad = $adResult->fetch_assoc()): ?>
                            <div class="col-md-4 mb-3">
                                <div class="card">
                                    <div class="card-body">
                                        <h6 class="card-title"><?php echo $ad['title']; ?></h6>
                                        <p class="card-text"><?php echo $ad['description']; ?></p>
                                        <p><strong>Price:</strong> $<?php echo number_format($ad['price'], 2); ?></p>
                                        <a href="view_guide_profile.php?guideEmail=<?php echo $guideEmail; ?>&action=add_to_cart&ad_id=<?php echo $ad['ad_id']; ?>" class="btn btn-primary">Book Tour</a>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <p>No verified ads available for this guide.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<script src="../js/main.js"></script>
<!-- Bootstrap and other JavaScript libraries -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

<?php
// Close the database connection
$conn->close();
?>
