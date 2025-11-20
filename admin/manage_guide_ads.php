<?php
session_start();
if (!isset($_SESSION['admin_username'])) {
    header("Location: login.php");
    exit();
}

include('../db/db.php');

// Fetch all tour ads
$sql = "SELECT tour_ads.*, guide.firstName, guide.lastName FROM tour_ads 
        JOIN guide ON tour_ads.guideid = guide.guideid";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Boxicons -->
    <link href='https://unpkg.com/boxicons@2.0.9/css/boxicons.min.css' rel='stylesheet'>
    <!-- My CSS -->
    <link rel="stylesheet" href="style.css">

    <title>Manage Guide Ads</title>
</head>
<body>

       <!-- Navbar -->
 <?php include('Header/panel.php'); ?>

    <!-- CONTENT -->
    <section id="content">
        <!-- MAIN CONTENT -->
        <main>
            <div class="head-title">
                <div class="left">
                    <h1>Manage Guide Ads</h1>
                    <ul class="breadcrumb">
                        <li>
                            <a href="dashboard.php">Dashboard</a>
                        </li>
                        <li><i class='bx bx-chevron-right'></i></li>
                        <li>
                            <a class="active" href="#">Manage Guide Ads</a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- GUIDE ADS TABLE -->
            <div class="table-data">
                <div class="order">
                    <table>
                        <thead>
                            <tr>
                                <th>Ad ID</th>
                                <th>Guide Name</th>
                                <th>Title</th>
                                <th>Description</th>
                                <th>Tour Date</th>
                                <th>Price</th>
                                <th>Created At</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['ad_id'] . "</td>";
            echo "<td>" . $row['firstName'] . " " . $row['lastName'] . "</td>";
            echo "<td>" . $row['title'] . "</td>";
            echo "<td>" . $row['description'] . "</td>";
            echo "<td>" . $row['tour_date'] . "</td>";
            echo "<td>$" . number_format($row['price'], 2) . "</td>";
            echo "<td>" . $row['created_at'] . "</td>";

            echo "<td>" . ($row['isVerified'] ? 'Verified' : 'Unverified') . "</td>";
            echo "<td>
                    <div class='action-buttons'>
                        <a href='delete_ad.php?id=" . $row['ad_id'] . "' onclick='return confirm(\"Are you sure you want to delete this ad?\")'><button class='delete-button'>Delete</button></a>";
            if ($row['isVerified']) {
                echo "<a href='toggle_ad_approval.php?id=" . $row['ad_id'] . "&action=unapprove'><button class='unapprove-button'>Unapprove</button></a>";
            } else {
                echo "<a href='toggle_ad_approval.php?id=" . $row['ad_id'] . "&action=approve'><button class='approve-button'>Approve</button></a>";
            }

            echo "   </div>
                  </td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='9'>No ads found</td></tr>";
    }
    ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
        <!-- MAIN CONTENT -->
    </section>
    <!-- CONTENT -->

    <script src="script.js"></script>
</body>
</html>

<?php
$conn->close();
?>
