<?php
// No database connection needed for this static content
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

    <title>Tourist Attractions in Sri Lanka</title>
</head>
<body>

<?php include '../Header/navbar.php'; ?>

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
                [
                    'name' => 'Ella Rock',
                    'description' => 'A popular hiking destination offering breathtaking views and scenic tea plantations.',
                    'image' => '../uploads/des/4.jpg'
                ],
                [
                    'name' => 'Nuwara Eliya',
                    'description' => 'Known as "Little England", this town is famous for its cool climate and tea plantations.',
                    'image' => '../uploads/des/5.jpg'
                ],
                [
                    'name' => 'Galle Fort',
                    'description' => 'A UNESCO World Heritage Site featuring colonial architecture and stunning ocean views.',
                    'image' => '../uploads/des/6.jpg'
                ],
                [
                    'name' => 'Anuradhapura',
                    'description' => 'One of the ancient capitals of Sri Lanka, rich in archaeological and religious significance.',
                    'image' => '../uploads/des/7.jpg'
                ],
                [
                    'name' => 'Dambulla Cave Temple',
                    'description' => 'Famous for its impressive cave temples and ancient Buddhist art.',
                    'image' => '../uploads/des/8.jpg'
                ],
                [
                    'name' => 'Polonnaruwa',
                    'description' => 'An ancient city with well-preserved ruins, showcasing the history of Sri Lanka.',
                    'image' => '../uploads/des/9.jpg'
                ],
                [
                    'name' => 'Horton Plains National Park',
                    'description' => 'A UNESCO World Heritage Site known for its unique biodiversity and stunning landscapes.',
                    'image' => '../uploads/des/10.jpg'
                ],
                [
                    'name' => 'Kandy Lake',
                    'description' => 'A serene lake in Kandy, perfect for a peaceful walk or boat ride.',
                    'image' => '../uploads/des/11.jpg'
                ],
                [
                    'name' => 'Mihintale',
                    'description' => 'A historic site known as the cradle of Buddhism in Sri Lanka, featuring ancient stupas and monasteries.',
                    'image' => '../uploads/des/12.jpg'
                ],
                [
                    'name' => 'Mirissa Beach',
                    'description' => 'A beautiful beach known for its whale watching and stunning sunsets.',
                    'image' => '../uploads/des/13.jpg'
                ],
                [
                    'name' => 'Adam\'s Peak',
                    'description' => 'A pilgrimage site famous for its sacred footprint and stunning views from the summit.',
                    'image' => '../uploads/des/14.jpg'
                ],
                [
                    'name' => 'Negombo Lagoon',
                    'description' => 'A tranquil lagoon ideal for birdwatching and boat tours.',
                    'image' => '../uploads/des/15.jpg'
                ],
            ];

            foreach ($attractions as $attraction) {
                echo "<div class='col-lg-4 col-md-6 pb-4'>";
                echo "<div class='card'>";
                echo "<img class='card-img-top' src='{$attraction['image']}' alt='{$attraction['name']}'>";
                echo "<div class='card-body'>";
                echo "<h5 class='card-title'>{$attraction['name']}</h5>";
                echo "<p class='card-text'>{$attraction['description']}</p>";
                echo "<a href='#' class='btn btn-primary'>Learn More</a>";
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
