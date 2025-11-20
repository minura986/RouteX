<?php
// Include database connection
include '../db/db.php';

// Fetch all guides
$sql = "SELECT firstName, lastName, gmail, phoneNumber, language, profileImage FROM guide";
$result = $conn->query($sql);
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

    <!-- My CSS -->
    <link rel="stylesheet" href="style.css">

    <title>View Guides</title>
</head>
<body>

<?php include '../Header/navbar.php'; ?>

<section class="container-fluid py-5">
    <div class="container pt-5 pb-3">
        <div class="text-center mb-3 pb-3">
            <h6 class="text-primary text-uppercase" style="letter-spacing: 5px;">Guides</h6>
            <h1>Our Travel Guides</h1>
        </div>
        <div class="row">
            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<div class='col-lg-3 col-md-4 col-sm-6 pb-2'>";
                    echo "<div class='team-item bg-white mb-4'>";
                    echo "<div class='team-img position-relative overflow-hidden'>";
                    echo "<img class='img-fluid w-100' style='width: 400px; height: 400px; object-fit: cover;' src='../guide/uploads/" . $row['profileImage'] . "' alt='Profile Image'>";
                    echo "<div class='team-social'>";
                    echo "<a class='btn btn-outline-primary btn-square' href=''><i class='fab fa-twitter'></i></a>";
                    echo "<a class='btn btn-outline-primary btn-square' href=''><i class='fab fa-facebook-f'></i></a>";
                    echo "<a class='btn btn-outline-primary btn-square' href=''><i class='fab fa-instagram'></i></a>";
                    echo "<a class='btn btn-outline-primary btn-square' href=''><i class='fab fa-linkedin-in'></i></a>";
                    echo "</div></div>";
                    echo "<div class='text-center py-4'>";
                    echo "<h5 class='text-truncate'>" . $row['firstName'] . " " . $row['lastName'] . "</h5>";
                    echo "<p class='m-0'>Email: " . $row['gmail'] . "</p>";
                    echo "<p class='m-0'>Phone: " . $row['phoneNumber'] . "</p>";
                    echo "<p class='m-0'>Language: " . $row['language'] . "</p>";
                    echo "<a href='view_guide_profile.php?guideEmail=" . $row['gmail'] . "' class='btn btn-primary mt-3'>View</a>"; // Added "Book Now" button
                    echo "</div></div></div>";
                }
            } else {
                echo "<p>No guides available.</p>";
            }
            ?>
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
$conn->close();
?>
