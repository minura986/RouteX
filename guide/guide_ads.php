<?php
// Include session and database connection
session_start();
include('../db/db.php');

// Ensure the guide is logged in
if (!isset($_SESSION['guideid'])) {
    header('Location: login.php');
    exit;
}

$guideid = $_SESSION['guideid'];

// Handle form submission for posting a new tour ad
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $tour_date = $_POST['tour_date'];
    $price = $_POST['price'];

    // Log the inputs for debugging
    echo "<script>console.log('Title: $title, Description: $description, Tour Date: $tour_date, price: $price');</script>";

    // Insert the ad into the database
    $insert_sql = "INSERT INTO tour_ads (guideid, title, description, tour_date, price) VALUES (?, ?, ?, ?, ?)";
    $insert_stmt = $conn->prepare($insert_sql);
    $insert_stmt->bind_param('isssd', $guideid, $title, $description, $tour_date, $price);

    // Execute and check for errors
    if ($insert_stmt->execute()) {
        echo "<script>alert('Ad posted successfully.'); window.location.href='guide_dashboard.php';</script>";
    } else {
        // Display error message if the query fails
        echo "<script>alert('Error posting ad: " . $insert_stmt->error . "');</script>";
    }
}

// Fetch ads posted by the guide
$ads_sql = "SELECT ad_id, guideid, title, description, tour_date, price FROM tour_ads WHERE guideid = ?";
$ads_stmt = $conn->prepare($ads_sql);
$ads_stmt->bind_param('i', $guideid);
$ads_stmt->execute();
$ads_result = $ads_stmt->get_result();

if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];

    // First, delete related bookings
    $delete_booking_sql = "DELETE FROM booking WHERE guideid = ?";
    $delete_booking_stmt = $conn->prepare($delete_booking_sql);
    $delete_booking_stmt->bind_param('i', $guideid);
    $delete_booking_stmt->execute();

    // Now delete the ad from the 'tour_ads' table
    $delete_ad_sql = "DELETE FROM tour_ads WHERE ad_id = ? AND guideid = ?";
    $delete_ad_stmt = $conn->prepare($delete_ad_sql);
    $delete_ad_stmt->bind_param('ii', $delete_id, $guideid);
    
    if ($delete_ad_stmt->execute()) {
        echo "<script>alert('Ad and related bookings deleted successfully.'); window.location.href='guide_dashboard.php';</script>";
    } else {
        echo "<script>alert('Error deleting ad: " . $delete_ad_stmt->error . "');</script>";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <title>Your Tour Ads</title>
    <style>
        body {
            background-color: #f8f9fa;
        }
        .card {
            margin-bottom: 20px;
        }
        .card-title {
            font-weight: bold;
        }
        .ad-card {
            border: 1px solid #007bff;
            border-radius: 10px;
            padding: 15px;
            background-color: #ffffff;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <?php include('navbar.php'); ?>

    <div class="container mt-4">

        <!-- Post a Tour Ad -->
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Post a Tour Ad</h5>
                <form method="POST" action="guide_dashboard.php">
                    <div class="form-group">
                        <label for="title">Title:</label>
                        <input type="text" id="title" name="title" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="description">Description:</label>
                        <textarea id="description" name="description" class="form-control" required></textarea>
                    </div>

                    <div class="form-group">
                        <label for="tour_date">Tour Date:</label>
                        <input type="date" id="tour_date" name="tour_date" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="price">Price:</label>
                        <input type="number" id="price" name="price" class="form-control" required step="0.01" min="0">
                    </div>

                    <button type="submit" class="btn btn-primary">Post Ad</button>
                </form>
            </div>
        </div>

        <!-- Display Posted Ads -->
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Your Posted Ads</h5>
                <?php if ($ads_result && mysqli_num_rows($ads_result) > 0) : ?>
                    <?php while ($ad = mysqli_fetch_assoc($ads_result)) : ?>
                        <div class="ad-card mb-3">
                            <h6><?php echo htmlspecialchars($ad['title']); ?></h6>
                            <p><?php echo htmlspecialchars($ad['description']); ?></p>
                            <p><strong>Tour Date:</strong> <?php echo htmlspecialchars($ad['tour_date']); ?></p>
                            <p><strong>Price:</strong> $<?php echo number_format($ad['price'], 2); ?></p>
                            <div class="d-flex justify-content-between">
                                <a href="update_ad.php?id=<?php echo $ad['ad_id']; ?>" class="btn btn-warning btn-sm">Update</a>
                                <a href="?delete_id=<?php echo $ad['ad_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this ad?');">Delete</a>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else : ?>
                    <p>No ads posted yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
</body>
</html>
