<?php
// Include session and database connection
session_start();
include('../db/db.php');

// Ensure the guide is logged in
if (!isset($_SESSION['guideid'])) {
    header('Location: login.php');
    exit;
}

// Fetch guide's basic info including verification status
$guideid = $_SESSION['guideid'];
$sql = "SELECT firstName, lastName, profileImage, isVerified FROM guide WHERE guideid = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $guideid);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    $guide = $result->fetch_assoc();
} else {
    echo "Guide information not available.";
    exit;
}
$stmt->close();

// Check if the ad form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $tour_date = $_POST['tour_date'];

    // Insert the tour ad into the database
    $insert_sql = "INSERT INTO tour_ads (guideid, title, description, tour_date) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($insert_sql);
    $stmt->bind_param('isss', $guideid, $title, $description, $tour_date);
    
    if ($stmt->execute()) {
        echo "Ad posted successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

// Fetch ads posted by the guide
$ads_sql = "SELECT title, description, tour_date FROM tour_ads WHERE guideid = ?";
$ads_stmt = $conn->prepare($ads_sql);
$ads_stmt->bind_param('i', $guideid);
$ads_stmt->execute();
$ads_result = $ads_stmt->get_result();
$ads_stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <title>Guide Dashboard</title>
    <style>
        .profile-pic {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 50%;
        }
        .verified-icon {
            position: absolute;
            bottom: 10px;
            right: 10px;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <?php include('navbar.php'); ?>

    <!-- Dashboard Content -->
    <div class="container mt-5">
        <h2 class="mb-4 text-center">Welcome to the Guide Dashboard, <?php echo htmlspecialchars($guide['firstName']); ?>!</h2> <!-- Welcome Message -->

        <div class="row">
            <!-- Profile Section -->
            <div class="col-md-4">
                <div class="card">
                    <div class="text-center mb-4 position-relative">
                        <img src="../guide/uploads/<?php echo htmlspecialchars($guide['profileImage']); ?>" alt="Profile Image" class="profile-pic" id="profile-pic">
                        
                        <!-- Display verification status -->
                        <?php if ($guide['isVerified']) : ?>
                            <span class="verified-icon">
                                <i class="fas fa-check-circle" style="color: green; font-size: 24px;"></i>
                            </span>
                        <?php else : ?>
                            <p class="text-center">Your profile is under review</p>
                        <?php endif; ?>
                    </div>
                    
                    <div class="card-body text-center">
                        <h5 class="card-title"><?php echo htmlspecialchars($guide['firstName']) . ' ' . htmlspecialchars($guide['lastName']); ?></h5>
                        <p class="card-text">Guide</p>
                        <a href="guide_profile.php" class="btn btn-primary">View Profile</a>
                    </div>
                </div>
            </div>

            <!-- Ads and Features Section -->
            <div class="col-md-8">
                <div class="row">
                    <!-- Manage Ads -->
                    <div class="col-md-6 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Ads</h5>
                                <p class="card-text">Post and Manage Your Ads</p>
                                <a href="guide_ads.php" class="btn btn-primary">Manage Ads</a>
                            </div>
                        </div>
                    </div>

                    <!-- Upcoming Tours -->
                    <div class="col-md-6 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Upcoming Tours</h5>
                                <p class="card-text">Manage your upcoming tours here.</p>
                                <a href="Manage_tours.php" class="btn btn-primary">Manage Tours</a>
                            </div>
                        </div>
                    </div>

                    <!-- Earnings -->
                    <div class="col-md-6 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Earnings</h5>
                                <p class="card-text">View your earnings summary.</p>
                                <a href="#" class="btn btn-primary">View Earnings</a>
                            </div>
                        </div>
                    </div>

                    <!-- Reviews -->
                    <div class="col-md-6 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Reviews</h5>
                                <p class="card-text">Check what tourists say about your tours.</p>
                                <a href="#" class="btn btn-primary">View Reviews</a>
                            </div>
                        </div>
                    </div>
                </div>     
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
</body>
</html>
