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

// Check if ID is provided in the URL
if (!isset($_GET['guideid'])) {
    header('Location: guide_dashboard.php');
    exit;
}

$ad_id = $_GET['id'];

// Fetch the ad details
$ad_sql = "SELECT title, description, tour_date, price FROM tour_ads WHERE id = ? AND guideid = ?";
$ad_stmt = $conn->prepare($ad_sql);
$ad_stmt->bind_param('ii', $ad_id, $guideid);
$ad_stmt->execute();
$ad_result = $ad_stmt->get_result();

if ($ad_result->num_rows === 0) {
    header('Location: guide_dashboard.php');
    exit;
}

$ad = $ad_result->fetch_assoc();

// Update the ad if the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $tour_date = $_POST['tour_date'];
    $price = $_POST['price'];

    $update_sql = "UPDATE tour_ads SET title = ?, description = ?, tour_date = ?, price = ? WHERE id = ? AND guideid = ?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param('sssddi', $title, $description, $tour_date, $price, $ad_id, $guideid);

    if ($update_stmt->execute()) {
        echo "<script>alert('Ad updated successfully.'); window.location.href='guide_dashboard.php';</script>";
    } else {
        echo "<script>alert('Error updating ad.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <title>Update Tour Ad</title>
    <style>
        body {
            background-color: #f8f9fa;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <?php include('navbar.php'); ?>

    <div class="container mt-4">
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Update Tour Ad</h5>
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="title">Title:</label>
                        <input type="text" id="title" name="title" class="form-control" value="<?php echo htmlspecialchars($ad['title']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="description">Description:</label>
                        <textarea id="description" name="description" class="form-control" required><?php echo htmlspecialchars($ad['description']); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="tour_date">Tour Date:</label>
                        <input type="date" id="tour_date" name="tour_date" class="form-control" value="<?php echo htmlspecialchars($ad['tour_date']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="price">Price:</label>
                        <input type="number" id="price" name="price" class="form-control" value="<?php echo htmlspecialchars($ad['price']); ?>" required step="0.01" min="0">
                    </div>

                    <button type="submit" class="btn btn-primary">Update Ad</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
</body>
</html>
