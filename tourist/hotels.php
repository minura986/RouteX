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

    <title>View Hotels</title>
</head>
<body>

<?php include '../Header/navbar.php'; ?>

<section class="container-fluid py-5">
    <div class="container pt-5 pb-3">
        <div class="text-center mb-3 pb-3">
            <h6 class="text-primary text-uppercase" style="letter-spacing: 5px;">Hotels</h6>
            <h1>Our Recommended Hotels in Sri Lanka</h1>
        </div>
        <div class="row">
            <?php
            // Hardcoded hotels data with images and links
            $hotels = [
                [
                    'name' => 'Galle Face Hotel',
                    'image' => '../uploads/Hotels/1.jpg',
                    'link' => 'https://www.gallefacehotel.com'
                ],
                [
                    'name' => 'Taj Samudra',
                    'image' => '../uploads/Hotels/2.jpg',
                    'link' => 'https://www.tajhotels.com/en-in/taj/taj-samudra-colombo/'
                ],
                [
                    'name' => 'Heritance Kandalama',
                    'image' => '../uploads/Hotels/3.jpg',
                    'link' => 'https://www.heritancehotels.com/kandalama/'
                ],
                [
                    'name' => 'Cinnamon Grand Colombo',
                    'image' => '../uploads/Hotels/2.jpg',
                    'link' => 'https://www.cinnamonhotels.com/cinnamongrand'
                ],
                [
                    'name' => 'Shangri-La Colombo',
                    'image' => '../uploads/Hotels/5.jpg',
                    'link' => 'https://www.shangri-la.com/colombo/shangrila/'
                ],
                [
                    'name' => 'Anantara Peace Haven Tangalle Resort',
                    'image' => '../uploads/Hotels/6.jpg',
                    'link' => 'https://www.anantara.com/en/peace-haven-tangalle'
                ],
                [
                    'name' => 'Amaya Lake Dambulla',
                    'image' => '../uploads/Hotels/7.jpg',
                    'link' => 'https://www.amayaresorts.com/amaya-lake-dambulla/'
                ],
                [
                    'name' => 'The Fortress Resort & Spa',
                    'image' => '../uploads/Hotels/8.jpg',
                    'link' => 'https://www.fortressresortandspa.com/'
                ],
                [
                    'name' => 'Jetwing Lighthouse',
                    'image' => '../uploads/Hotels/9.jpg',
                    'link' => 'https://www.jetwinghotels.com/jetwinglighthouse/'
                ],
                [
                    'name' => 'Uga Ulagalla',
                    'image' => '../uploads/Hotels/10.jpg',
                    'link' => 'https://www.ugaescapes.com/uga-ulagalla/'
                ]
            ];

            foreach ($hotels as $hotel) {
                echo "<div class='col-lg-3 col-md-4 col-sm-6 pb-2'>";
                echo "<div class='team-item bg-white mb-4'>";
                echo "<div class='team-img position-relative overflow-hidden'>";
                echo "<img class='img-fluid w-100' style='width: 400px; height: 400px; object-fit: cover;' src='" . $hotel['image'] . "' alt='" . $hotel['name'] . " Image'>";
                echo "</div>";
                echo "<div class='text-center py-4'>";
                echo "<h5 class='text-truncate'>" . $hotel['name'] . "</h5>";
                echo "<a href='" . $hotel['link'] . "' target='_blank' class='btn btn-primary mt-3'>Book Now</a>"; // "Book Now" button that links to the hotel site
                echo "</div></div></div>";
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
