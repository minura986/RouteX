<?php
session_start();
if (!isset($_SESSION['admin_username'])) {
    header("Location: login.php");
    exit();
}

include '../db/db.php';

if (isset($_GET['id'])) {
    $guideid = $_GET['id'];

    $sql = "SELECT * FROM guide WHERE guideid = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $guideid);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $guide = $result->fetch_assoc();
    } else {
        echo "No guide found with that ID.";
        exit;
    }
} else {
    echo "Invalid ID.";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $firstName = $_POST['firstName'];
    $lastName = $_POST['lastName'];
    $gender = $_POST['gender'];
    $gmail = $_POST['gmail'];
    $country = $_POST['country'];
    $phoneNumber = $_POST['phoneNumber'];
    $language = $_POST['language'];

    if (isset($_FILES['profileImage']) && $_FILES['profileImage']['error'] == 0) {
        $allowed_types = ['jpg', 'jpeg', 'png'];
        $file_ext = pathinfo($_FILES['profileImage']['name'], PATHINFO_EXTENSION);
        $max_size = 2 * 1024 * 1024;

        if (in_array($file_ext, $allowed_types) && $_FILES['profileImage']['size'] <= $max_size) {
            $target_dir = "../guide/uploads/";
            $file_name = uniqid() . '.' . $file_ext;
            $target_file = $target_dir . $file_name;

            if (move_uploaded_file($_FILES['profileImage']['tmp_name'], $target_file)) {
                $profileImage = $file_name;
            } else {
                echo "Error uploading the image.";
                $profileImage = $guide['profileImage'];
            }
        } else {
            echo "Invalid file type or file too large (max 2MB).";
            $profileImage = $guide['profileImage'];
        }
    } else {
        $profileImage = $guide['profileImage'];
    }

    $updateSql = "UPDATE guide SET firstName=?, lastName=?, gender=?, gmail=?, country=?, phoneNumber=?, language=?, profileImage=? WHERE guideid=?";
    $stmt = $conn->prepare($updateSql);
    $stmt->bind_param('ssssssssi', $firstName, $lastName, $gender, $gmail, $country, $phoneNumber, $language, $profileImage, $guideid);

    if ($stmt->execute()) {
        header('Location: manage_guide.php');
        exit;
    } else {
        echo "Error updating guide: " . $conn->error;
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
    <title>Edit Guide</title>
</head>
<body>
    <?php include('Header/panel.php'); ?>

    <section id="content">
        <main>
            <div class="head-title">
                <div class="left">
                    <h1>Edit Guide</h1>
                    <ul class="breadcrumb">
                        <li><a href="dashboard.php">Dashboard</a></li>
                        <li><i class='bx bx-chevron-right'></i></li>
                        <li><a class="active" href="#">Edit Guide</a></li>
                    </ul>
                </div>
            </div>

            <div class="table-data">
                <div class="order">
                    <form action="edit_guide.php?id=<?php echo $guideid; ?>" method="POST" enctype="multipart/form-data">
                        <table>
                            <tr>
                                <td><label for="firstName">First Name:</label></td>
                                <td><input type="text" name="firstName" value="<?php echo htmlspecialchars($guide['firstName']); ?>" required></td>
                            </tr>
                            <tr>
                                <td><label for="lastName">Last Name:</label></td>
                                <td><input type="text" name="lastName" value="<?php echo htmlspecialchars($guide['lastName']); ?>" required></td>
                            </tr>
                            <tr>
                                <td><label for="gender">Gender:</label></td>
                                <td>
                                    <select name="gender" required>
                                        <option value="Male" <?php echo $guide['gender'] == 'Male' ? 'selected' : ''; ?>>Male</option>
                                        <option value="Female" <?php echo $guide['gender'] == 'Female' ? 'selected' : ''; ?>>Female</option>
                                        <option value="Other" <?php echo $guide['gender'] == 'Other' ? 'selected' : ''; ?>>Other</option>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td><label for="gmail">Email:</label></td>
                                <td><input type="email" name="gmail" value="<?php echo htmlspecialchars($guide['gmail']); ?>" required></td>
                            </tr>
                            <tr>
                                <td><label for="country">Country:</label></td>
                                <td><input type="text" name="country" value="<?php echo htmlspecialchars($guide['country']); ?>" required></td>
                            </tr>
                            <tr>
                                <td><label for="phoneNumber">Phone Number:</label></td>
                                <td><input type="text" name="phoneNumber" value="<?php echo htmlspecialchars($guide['phoneNumber']); ?>" required></td>
                            </tr>
                            <tr>
                                <td><label for="language">Language:</label></td>
                                <td><input type="text" name="language" value="<?php echo htmlspecialchars($guide['language']); ?>" required></td>
                            </tr>
                            <tr>
                                <td><label for="profileImage">Profile Image (JPG, PNG):</label></td>
                                <td>
                                    <input type="file" name="profileImage">
                                    <?php if (!empty($guide['profileImage'])): ?>
                                        <img src="../guide/uploads/<?php echo $guide['profileImage']; ?>" alt="Profile Image" style="width: 100px; height: 100px; object-fit: cover; margin-top: 10px;">
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2">
                                    <button type="submit">Update Guide</button>
                                </td>
                            </tr>
                        </table>
                    </form>
                </div>
            </div>
        </main>
    </section>

    <script src="script.js"></script>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
