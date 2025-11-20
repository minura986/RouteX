<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Montserrat|Ubuntu|Poppins:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/styles.css">
    <title>About Us</title>

    <style>
        body {
            background-color: #f9f9f9;
        }
        .about-section {
            padding: 60px 0;
            background: linear-gradient(to right, #ffffff, #e9ecef);
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            margin: 40px 0;
        }
        .about-title {
            text-align: center;
            margin-bottom: 40px;
            font-weight: 700;
            font-size: 2.5rem;
            color: #212121;
        }
        .about-content {
            text-align: justify;
            margin: 0 0%;
            font-size: 1.2rem;
            color: #333;
            line-height: 1.6;
        }
        .about-content p {
            margin-bottom: 10px;
        }
        .carousel-item img {
            border-radius: 8px; /* Rounded corners for images */
            max-height: 500px;  /* Limit height for better appearance */
            object-fit: cover;   /* Ensure images cover the area without distortion */
            margin: auto; /* Center the image */
        }
        .carousel-caption {
            background: rgba(0, 0, 0, 0.5); /* Dark background for better text contrast */
            color: #ffffff;
            padding: 10px 20px; /* Padding for the caption */
            border-radius: 5px;  /* Rounded corners for the caption */
        }
        .cta-button {
            text-align: center;
            margin-top: 40px;
        }
        .cta-button a {
            padding: 10px 30px;
            background-color: #b73030;
            color: #fff;
            border-radius: 5px;
            text-decoration: none;
            font-size: 1.2rem;
        }
        @media (max-width: 768px) {
            .about-content {
                margin: 0 5%;
            }
            .carousel-item img {
                max-width: 100%;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <?php include('../Header/navbar.php'); ?>

    <!-- About Section Start -->
    <div class="about-section">
        <div class="container">
            <h2 class="about-title">About Us</h2>

            <!-- Call to Action Section Start -->
            <div class="cta-section">
                <div class="container">
                    <div class="cta-button">
                        <a href="../chatbot/bot.php">Chatbot</a>
                    </div>
                </div>
            </div>
            <!-- Call to Action Section End -->

            <!-- Carousel for images -->
            <div id="aboutCarousel" class="carousel slide mt-4" data-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="../uploads/des/1.jpg" alt="First slide" class="d-block w-100">
                        <div class="carousel-caption d-none d-md-block">
                            <h5>Stunning Destinations</h5>
                            <p>Explore the beauty of the world with us.</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="../uploads/des/2.jpg" alt="Second slide" class="d-block w-100">
                        <div class="carousel-caption d-none d-md-block">
                            <h5>Unique Experiences</h5>
                            <p>Experience the culture and traditions like never before.</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="../uploads/des/3.jpg" alt="Third slide" class="d-block w-100">
                        <div class="carousel-caption d-none d-md-block">
                            <h5>Adventure Awaits</h5>
                            <p>Join us for thrilling outdoor activities and adventures!</p>
                        </div>
                    </div>
                </div>
                <a class="carousel-control-prev" href="#aboutCarousel" role="button" data-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="sr-only">Previous</span>
                </a>
                <a class="carousel-control-next" href="#aboutCarousel" role="button" data-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="sr-only">Next</span>
                </a>
            </div>

            <!-- About Content -->
            <div class="row mt-4">
                <div class="col-lg-12 about-content">
                    <p>Welcome to our tourism platform, where we aim to provide you with the best travel experiences! Our mission is to connect travelers with local guides, unique tours, and unforgettable adventures.</p>
                    <p>Our team is dedicated to ensuring that every journey you take is not just a trip, but a memorable experience. Whether you’re looking for thrilling outdoor activities, cultural explorations, or relaxing getaways, we have something for everyone.</p>
                    <p>We believe in the power of local knowledge and expertise. That's why we work closely with local guides who are passionate about sharing their culture, traditions, and hidden gems with you. Your satisfaction is our priority, and we’re here to assist you at every step of your journey.</p>
                    <p>Join us as we explore the world together, and let us help you create memories that will last a lifetime!</p>
                </div>
            </div>
        </div>
    </div>
    <!-- About Section End --> 

  <!-- Template Javascript -->
  <script src="../js/main.js"></script>

    <!-- Optional JavaScript -->
    <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
</body>
</html>
