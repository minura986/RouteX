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

    <title>View Restaurants</title>
</head>
<body>

<?php include '../Header/navbar.php'; ?>

<section class="container-fluid py-5">
    <div class="container pt-5 pb-3">
        <div class="text-center mb-3 pb-3">
            <h6 class="text-primary text-uppercase" style="letter-spacing: 5px;">Restaurants</h6>
            <h1>Our Recommended Restaurants in Sri Lanka</h1>
        </div>
        <div class="row">
            <?php
            $restaurants = [
                [
                    'name' => 'Ministry of Crab',
                    'image' => '../uploads/rest/1.jpg',
                    'link' => 'https://ministryofcrab.com'
                ],
                [
                    'name' => 'Nihonbashi',
                    'image' => '../uploads/rest/2.jpg',
                    'link' => 'https://www.nihonbashi.lk'
                ],
                [
                    'name' => 'The Gallery Café',
                    'image' => '../uploads/rest/3.jpeg',
                    'link' => 'http://thegallerycafe.com'
                ],
                [
                    'name' => 'The Lagoon',
                    'image' => '../uploads/rest/4.jpg',
                    'link' => 'https://www.cinnamonhotels.com/thelagoon'
                ],
                [
                    'name' => 'Café Kumbuk',
                    'image' => '../uploads/rest/5.jpg',
                    'link' => 'https://cafekumbuk.com'
                ],
                [
                    'name' => 'Kottu House',
                    'image' => '../uploads/rest/6.jpg',
                    'link' => 'http://kottuhouse.com'
                ],
                [
                    'name' => 'Bistro 5',
                    'image' => '../uploads/rest/7.jpeg',
                    'link' => 'https://www.bistro5.com'
                ],
                [
                    'name' => 'The Fat Crab',
                    'image' => '../uploads/rest/8.jpg',
                    'link' => 'https://thefatcrab.lk'
                ],
            ];

            foreach ($restaurants as $restaurant) {
                echo "<div class='col-lg-3 col-md-4 col-sm-6 pb-2'>";
                echo "<div class='team-item bg-white mb-4'>";
                echo "<div class='team-img position-relative overflow-hidden'>";
                echo "<img class='img-fluid w-100' style='width: 400px; height: 400px; object-fit: cover;' src='" . $restaurant['image'] . "' alt='" . $restaurant['name'] . " Image'>";
                echo "</div>";
                echo "<div class='text-center py-4'>";
                echo "<h5 class='text-truncate'>" . $restaurant['name'] . "</h5>";
                echo "<a href='" . $restaurant['link'] . "' target='_blank' class='btn btn-primary mt-3'>View Menu</a>"; // "View Menu" button that links to the restaurant site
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
