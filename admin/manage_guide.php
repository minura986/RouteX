<?php
session_start();
if (!isset($_SESSION['admin_username'])) {
    header("Location: login.php");
    exit();
}

include('../db/db.php');

// Fetch all guides
$sql = "SELECT * FROM guide";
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
    
    <title>Manage Guides</title>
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
                    <h1>Manage Guides</h1>
                    <ul class="breadcrumb">
                        <li>
                            <a href="dashboard.php">Dashboard</a>
                        </li>
                        <li><i class='bx bx-chevron-right'></i></li>
                        <li>
                            <a class="active" href="#">Manage Guides</a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- GUIDE TABLE -->
            <div class="table-data">
                <div class="order">
                    <table>
                        <thead>
                            <tr>
                                <th>Guide ID</th>
                                <th>First Name</th>
                                <th>Last Name</th>
                                <th>Gender</th>
                                <th>Email</th>
                                <th>Country</th>
                                <th>Phone Number</th>
                                <th>Language</th>
                                <th>Profile Image</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td>" . $row['guideid'] . "</td>";
                                    echo "<td>" . $row['firstName'] . "</td>";
                                    echo "<td>" . $row['lastName'] . "</td>";
                                    echo "<td>" . $row['gender'] . "</td>";
                                    echo "<td>" . $row['gmail'] . "</td>";
                                    echo "<td>" . $row['country'] . "</td>";
                                    echo "<td>" . $row['phoneNumber'] . "</td>";
                                    echo "<td>" . $row['language'] . "</td>";
                                    echo "<td><img src='../guide/uploads/" . $row['profileImage'] . "' alt='Profile Image' style='width: 50px; height: 50px; object-fit: cover;'></td>";
                                    echo "<td>" . ($row['isVerified'] ? 'Verified' : 'Unverified') . "</td>";
                                    echo "<td>
                                            <div class='action-buttons'>
                                                <a href='edit_guide.php?id=" . $row['guideid'] . "'><button class='manage-button'>Manage</button></a>
                                                <a href='delete_guide.php?id=" . $row['guideid'] . "' onclick='return confirm(\"Are you sure you want to delete this guide?\")'><button class='delete-button'>Delete</button></a>";
                                    if ($row['isVerified']) {
                                        echo "<a href='toggle_approval.php?id=" . $row['guideid'] . "&action=unapprove'><button class='unapprove-button'>Unapprove</button></a>";
                                    } else {
                                        echo "<a href='toggle_approval.php?id=" . $row['guideid'] . "&action=approve'><button class='approve-button'>Approve</button></a>";
                                    }

                                    echo "   </div>
                                          </td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='11'>No guides found</td></tr>";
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
