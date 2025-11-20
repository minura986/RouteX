<?php
session_start();
if (!isset($_SESSION['admin_username'])) {
    header("Location: login.php");
    exit();
}

include('../db/db.php');

if (isset($_GET['id'])) {
    $touristid = $_GET['id'];

    // Fetch the current details of the tourist
    $sql = "SELECT * FROM tourist WHERE touristid = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $touristid);
    $stmt->execute();
    $result = $stmt->get_result();
    $tourist = $result->fetch_assoc();

    if (!$tourist) {
        echo "Tourist not found.";
        exit();
    }
} else {
    echo "No tourist selected.";
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $firstName = $_POST['firstName'];
    $lastName = $_POST['lastName'];
    $gender = $_POST['gender'];
    $gmail = $_POST['gmail'];
    $country = $_POST['country'];
    $phoneNumber = $_POST['phoneNumber'];

    // Update tourist details
    $sql = "UPDATE tourist SET firstName = ?, lastName = ?, gender = ?, gmail = ?, country = ?, phoneNumber = ? WHERE touristid = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssi", $firstName, $lastName, $gender, $gmail, $country, $phoneNumber, $touristid);

    if ($stmt->execute()) {
        header("Location: manage_tourists.php");
        exit();
    } else {
        echo "Error updating tourist.";
    }
}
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
    
    <title>Edit Tourist</title>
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
                    <h1>Edit Tourist</h1>
                    <ul class="breadcrumb">
                        <li>
                            <a href="dashboard.php">Dashboard</a>
                        </li>
                        <li><i class='bx bx-chevron-right'></i></li>
                        <li>
                            <a class="active" href="#">Edit Tourist</a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- TOURIST FORM -->
            <div class="table-data">
                <div class="order">
                    <form action="edit_tourist.php?id=<?php echo $touristid; ?>" method="POST">
                        <table>
                            <tr>
                                <td><label for="firstName">First Name:</label></td>
                                <td><input type="text" name="firstName" value="<?php echo htmlspecialchars($tourist['firstName']); ?>" required></td>
                            </tr>
                            <tr>
                                <td><label for="lastName">Last Name:</label></td>
                                <td><input type="text" name="lastName" value="<?php echo htmlspecialchars($tourist['lastName']); ?>" required></td>
                            </tr>
                            <tr>
                                <td><label for="gender">Gender:</label></td>
                                <td>
                                    <select name="gender" required>
                                        <option value="Male" <?php echo $tourist['gender'] == 'Male' ? 'selected' : ''; ?>>Male</option>
                                        <option value="Female" <?php echo $tourist['gender'] == 'Female' ? 'selected' : ''; ?>>Female</option>
                                        <option value="Other" <?php echo $tourist['gender'] == 'Other' ? 'selected' : ''; ?>>Other</option>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td><label for="gmail">Email:</label></td>
                                <td><input type="email" name="gmail" value="<?php echo htmlspecialchars($tourist['gmail']); ?>" required></td>
                            </tr>
                            <tr>
                                <td><label for="country">Country:</label></td>
                                <td><input type="text" name="country" value="<?php echo htmlspecialchars($tourist['country']); ?>" required></td>
                            </tr>
                            <tr>
                                <td><label for="phoneNumber">Phone Number:</label></td>
                                <td><input type="text" name="phoneNumber" value="<?php echo htmlspecialchars($tourist['phoneNumber']); ?>" required></td>
                            </tr>
                            <tr>
                                <td colspan="2">
                                    <button type="submit">Update Tourist</button>
                                </td>
                            </tr>
                        </table>
                    </form>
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
