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
    <meta charset="utf-8">
    <title>RouteX</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Free HTML Templates" name="keywords">
    <meta content="Free HTML Templates" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet"> 

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="../css/style.css" rel="stylesheet">
</head>
<body>
    
    <!-- Navbar -->
    <?php include('../Header/navbar.php'); ?>

 <!-- Carousel Start -->
 <div class="container-fluid p-0">
        <div id="header-carousel" class="carousel slide" data-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img class="w-100" src="../img/carousel-1.jpg" alt="Image">
                    <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                        <div class="p-3" style="max-width: 900px;">
                            <h4 class="text-white text-uppercase mb-md-3">Tours & Travel</h4>
                            <h1 class="display-3 text-white mb-md-4">Let's Discover The World Together</h1>                       
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <img class="w-100" src="../img/carousel-2.jpg" alt="Image">
                    <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                        <div class="p-3" style="max-width: 900px;">
                            <h4 class="text-white text-uppercase mb-md-3">Tours & Travel</h4>
                            <h1 class="display-3 text-white mb-md-4">Discover Amazing Places With Us</h1>
                        </div>
                    </div>
                </div>
            </div>
            <a class="carousel-control-prev" href="#header-carousel" data-slide="prev">
                <div class="btn btn-dark" style="width: 45px; height: 45px;">
                    <span class="carousel-control-prev-icon mb-n2"></span>
                </div>
            </a>
            <a class="carousel-control-next" href="#header-carousel" data-slide="next">
                <div class="btn btn-dark" style="width: 45px; height: 45px;">
                    <span class="carousel-control-next-icon mb-n2"></span>
                </div>
            </a>
        </div>
    </div>
    <!-- Carousel End -->

<!-- About Start -->
<div class="container-fluid py-5">
        <div class="container pt-5">
            <div class="row">
                <div class="col-lg-6" style="min-height: 500px;">
                    <div class="position-relative h-100">
                        <img class="position-absolute w-100 h-100" src="../img/a.jpg" style="object-fit: cover;">
                    </div>
                </div>
                <div class="col-lg-6 pt-5 pb-lg-5">
                    <div class="about-text bg-white p-4 p-lg-5 my-lg-5">
                        <h6 class="text-primary text-uppercase" style="letter-spacing: 5px;">About Us</h6>
                        <h1 class="mb-3">Discover Sri Lanka: Best Tour Packages in Your Budget!</h1>
                        <p>Ready for an unforgettable adventure without breaking the bank? Explore the tropical paradise of Sri Lanka with our specially curated tour packages that fit your budget!</p>
                        <div class="row mb-4">
                            <div class="col-6">
                                <img class="img-fluid" src="img/about-1.jpg" alt="">
                            </div>
                            <div class="col-6">
                                <img class="img-fluid" src="img/about-2.jpg" alt="">
                            </div>
                        </div>
                        <a href="guiders.php" class="btn btn-primary mt-1">Book Now</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->


 <!-- Feature Start -->
<div class="container-fluid pb-5">
    <div class="container pb-5">
        <div class="row">
            <div class="col-md-4">
                <div class="d-flex mb-4 mb-lg-0">
                    <div class="d-flex flex-shrink-0 align-items-center justify-content-center bg-primary mr-3" style="height: 100px; width: 100px;">
                        <i class="fa fa-2x fa-money-check-alt text-white"></i>
                    </div>
                    <div class="d-flex flex-column">
                        <h5 class="">Competitive Pricing</h5>
                        <p class="m-0">Get the best rates in the market without compromising on quality or service.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="d-flex mb-4 mb-lg-0">
                    <div class="d-flex flex-shrink-0 align-items-center justify-content-center bg-primary mr-3" style="height: 100px; width: 100px;">
                        <i class="fa fa-2x fa-award text-white"></i>
                    </div>
                    <div class="d-flex flex-column">
                        <h5 class="">Best Services</h5>
                        <p class="m-0">Experience top-notch service that exceeds your expectations every time.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="d-flex mb-4 mb-lg-0">
                    <div class="d-flex flex-shrink-0 align-items-center justify-content-center bg-primary mr-3" style="height: 100px; width: 100px;">
                        <i class="fa fa-2x fa-globe text-white"></i>
                    </div>
                    <div class="d-flex flex-column">
                        <h5 class="">Worldwide Coverage</h5>
                        <p class="m-0">Reach customers globally with our extensive network and services.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Feature End -->

    <!-- Destination Section Start -->
    <section class="container-fluid py-5">
        <div class="container pt-5 pb-3">
            <div class="text-center mb-3 pb-3">
                <h6 class="text-primary text-uppercase" style="letter-spacing: 5px;">Destinations</h6>
                <h1>Popular Tourist Attractions in Sri Lanka</h1>
            </div>
            <div class="row">
                <?php
                $attractions = [
                    [
                        'name' => 'Sigiriya Rock Fortress',
                        'description' => 'An ancient rock fortress and a UNESCO World Heritage Site, famous for its frescoes and stunning views.',
                        'image' => '../uploads/des/1.jpg'
                    ],
                    [
                        'name' => 'Temple of the Tooth',
                        'description' => 'A sacred temple in Kandy housing the relic of the tooth of the Buddha, attracting thousands of pilgrims.',
                        'image' => '../uploads/des/2.jpg'
                    ],
                    [
                        'name' => 'Yala National Park',
                        'description' => 'Famous for its diverse wildlife, including leopards, elephants, and various bird species.',
                        'image' => '../uploads/des/3.jpg'
                    ],
                    

                ];

                foreach ($attractions as $attraction) {
                    echo "<div class='col-lg-4 col-md-6 pb-4'>";
                    echo "<div class='card'>";
                    echo "<img class='card-img-top' src='{$attraction['image']}' alt='{$attraction['name']}'>";
                    echo "<div class='card-body'>";
                    echo "<h5 class='card-title'>{$attraction['name']}</h5>";
                    echo "<p class='card-text'>{$attraction['description']}</p>";
                    echo "</div></div></div>";
                }
                ?>
            </div>
        </div>
    </section>
   

    <!-- Team Section Start -->
     <!-- Team Start -->
   <div class="container-fluid py-5">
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
                        echo "<a href='view_guide_profile.php?guideEmail=" . $row['gmail'] . "' class='btn btn-primary mt-3'>View</a>";
                        echo "</div></div></div>";
                    }
                } else {
                    echo "<p>No guides available.</p>";
                }
                ?>
            </div>
        </div>
    </div>
    <!-- Team End -->



    <!-- Back to Top Button -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="fa fa-angle-double-up"></i></a>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
    <script src="../js/main.js"></script>
</body>
</html>
