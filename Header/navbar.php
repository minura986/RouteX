<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>RouteX</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="keywords" content="Free HTML Templates">
    <meta name="description" content="Free HTML Templates">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="../css/style.css" rel="stylesheet">

    <!-- Custom Styles -->
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }

        .contact-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 20px; /* Adds space between the cards */
            padding: 20px; /* Padding around the container */
        }

        .contact-section {
            background-color: #f9f9f9;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            padding: 20px;
            flex: 1 1 calc(33% - 20px); /* Adjusts the card width and accounts for the gap */
            transition: transform 0.3s;
            max-width: calc(33% - 20px); /* Ensures maximum width */
        }

        .contact-section:hover {
            transform: translateY(-5px);
        }

        .contact-tel img,
        .contact-img img {
            height: 50px;
            margin-right: 10px;
        }

        .contact-icon {
            font-weight: 500;
            margin-right: 10px;
        }

        .contact-img-topic {
            margin-top: 10px;
        }

        .contact-info {
            margin-top: 10px;
        }

        .contact-map iframe {
            border: 0;
            border-radius: 10px;
        }

        @media (max-width: 768px) {
            .contact-section {
                flex: 1 1 calc(100% - 20px); /* Full width for smaller screens */
                max-width: calc(100% - 20px); /* Ensures maximum width */
            }
        }
    </style>
</head>

<body>
    
<!-- Navbar Start -->
<div class="container-fluid position-relative nav-bar p-0">
    <div class="container-lg position-relative p-0 px-lg-3" style="z-index: 9;">
        <nav class="navbar navbar-expand-lg bg-light navbar-light shadow-lg py-3 py-lg-0 pl-3 pl-lg-5">
            <a href="" class="navbar-brand">
                <h1 class="m-0 text-primary">
                    <img src="../img/logoo.png" alt="" style="height: 80px; vertical-align: middle;">
                </h1>
            </a>
            <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-between px-3" id="navbarCollapse">
                <div class="navbar-nav ml-auto py-0">
                    <a href="../tourist/index.php" class="nav-item nav-link active">Home</a>
                    <a href="about.php" class="nav-item nav-link">About</a>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">Our Services</a>
                        <div class="dropdown-menu border-0 rounded-0 m-0">
                            <a href="../tourist/guiders.php" class="dropdown-item">Guiders</a>
                            <a href="../tourist/vehicle.php" class="dropdown-item">Rent a vehicle</a>
                        </div>
                    </div>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">Bookings</a>
                        <div class="dropdown-menu border-0 rounded-0 m-0">
                            <a href="../tourist/hotels.php" class="dropdown-item">Hotels</a>
                            <a href="../tourist/restaurant.php" class="dropdown-item">Restaurant</a>
                        </div>
                    </div>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">Pages</a>
                        <div class="dropdown-menu border-0 rounded-0 m-0">
                            <a href="../tourist/destinations.php" class="dropdown-item">Destination</a>
                            <a href="SOS.php" class="dropdown-item">SOS</a>
                        </div>
                    </div>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">Profile</a>
                        <div class="dropdown-menu border-0 rounded-0 m-0">
                            <a href="tourist_dashboard.php" class="dropdown-item">Dashboard</a>
                            <a href="logout.php" class="dropdown-item">Logout</a>            
                        </div>
                    </div>
                    <!-- Cart Icon -->
                    <a href="cart.php" class="nav-item nav-link">
                        <i class="fas fa-shopping-cart"></i>
                    </a>
                    <div id="google_translate_element"></div>
                    <script type="text/javascript">
function googleTranslateFunction(){
new google.translate.TranslateElement({pageLanguage:'en', layout:google.translate.TranslateElement.InlineLayout.SIMPLE},'google_translate_element');
} </script>

<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateFunction"></script>
                </div>
            </div>
        </nav>
    </div>
</div>
<!-- Navbar End -->




      <!-- JavaScript Libraries -->
      <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
      <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
      <script src="lib/easing/easing.min.js"></script>
      <script src="lib/owlcarousel/owl.carousel.min.js"></script>
      <script src="lib/tempusdominus/js/moment.min.js"></script>
      <script src="lib/tempusdominus/js/moment-timezone.min.js"></script>
      <script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>
  
      <!-- Contact Javascript File -->
      <script src="mail/jqBootstrapValidation.min.js"></script>
      <script src="mail/contact.js"></script>
  
      <!-- Template Javascript -->
      <script src="js/main.js"></script>
</body>

</html>
