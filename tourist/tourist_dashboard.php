<?php
// Include session and database connection
session_start();
include('../db/db.php');

// Ensure the tourist is logged in
if (!isset($_SESSION['touristid'])) {
    header('Location: login.php');
    exit;
}

$touristid = $_SESSION['touristid'];

// Fetch tourist's basic info
$sql = "SELECT * FROM tourist WHERE touristid = '$touristid'";
$result = mysqli_query($conn, $sql);
if ($result && mysqli_num_rows($result) > 0) {
    $tourist = mysqli_fetch_assoc($result);
} else {
    echo "Tourist information not available.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <title>Tourist Dashboard</title>
    <style>
        .profile-pic {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 50%;
        }
        .dashboard-card {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <?php include('../Header/navbar.php'); ?>

    <!-- Dashboard Content -->
    <div class="container mt-5">
        <h2 class="mb-4 text-center">Welcome to your Dashboard, <?php echo $tourist['firstName']; ?>!</h2> 
        <div class="row">
            <!-- Profile Section -->
            <div class="col-md-4">
                <div class="card">
                    <div class="text-center mb-4">
                        <?php 
                        
                        if (!empty($tourist['profileImage'])) {
                            $profileImagePath = '../uploads/' . $tourist['profileImage']; 
                        } else {
                            $profileImagePath = '../uploads/default-profile.png';
                        }
                        ?>
                        <img src="<?php echo $profileImagePath; ?>" alt="Profile Image" class="profile-pic" id="profile-pic">
                    </div>
                    
                    <div class="card-body text-center">
                        <h5 class="card-title"><?php echo $tourist['firstName'] . ' ' . $tourist['lastName']; ?></h5>
                        <p class="card-text">From: <?php echo $tourist['country']; ?></p>
                        <p class="card-text">Gender: <?php echo $tourist['gender']; ?></p>
                        <p class="card-text">Email: <?php echo $tourist['gmail']; ?></p>
                        <p class="card-text">Phone: <?php echo $tourist['phoneNumber']; ?></p>
                        <a href="tourist_profile.php" class="btn btn-primary">View Profile</a>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="row">
                    <!-- Bookings Card -->
                    <div class="col-md-6 dashboard-card">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">My Bookings</h5>
                                <p class="card-text">View and manage your bookings.</p>
                                <a href="tourist_bookings.php" class="btn btn-primary">Manage Bookings</a>
                            </div>
                        </div>
                    </div>

                    <!-- Emergency Services Card -->
                    <div class="col-md-6 dashboard-card">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Emergency Services</h5>
                                <p class="card-text">Access emergency contacts and services.</p>
                                <a href="SOS.php" class="btn btn-primary">Get Help</a>
                            </div>
                        </div>
                    </div>

                    <!-- Logout Card -->
                    <div class="col-md-6 dashboard-card">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Logout</h5>
                                <p class="card-text">Logout from your account.</p>
                                <a href="logout.php" class="btn btn-danger">Logout</a>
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
