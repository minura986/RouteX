<?php
include '../db/db.php';

// Get vehicle details for updating
if (isset($_GET['vehicleId'])) {
    $vehicleId = $_GET['vehicleId'];

    // Fetch vehicle details from the database
    $query = "SELECT * FROM vehicle WHERE vehicleId='$vehicleId'";
    $result = mysqli_query($conn, $query);
    $vehicle = mysqli_fetch_assoc($result);
} else {
    echo "Vehicle ID not provided.";
    exit();
}

// Handle the form submission for updating
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $vehicleId = $_POST['vehicleId'];
    $vehicleNumber = $_POST['vehicleNumber'];
    $vehicleModule = $_POST['vehicleModule'];
    $location = $_POST['location'];
    $ownerName = $_POST['ownerName'];
    $ownerPhoneNumber = $_POST['ownerPhoneNumber'];
    $price = $_POST['price'];
    $description = $_POST['description'];

    // Handle the file upload
    if (!empty($_FILES['vehicleImage']['name'])) {
        $vehicleImage = $_FILES['vehicleImage']['name'];
        $targetDir = "uploads/";
        $targetFile = $targetDir . basename($vehicleImage);
        $uploadOk = 1;
        $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

        // Check if the file is an actual image
        $check = getimagesize($_FILES['vehicleImage']['tmp_name']);
        if ($check === false) {
            echo "File is not an image.";
            $uploadOk = 0;
        }

        // Check file size (optional: set a limit)
        if ($_FILES['vehicleImage']['size'] > 500000) {
            echo "Sorry, your file is too large.";
            $uploadOk = 0;
        }

        // Allow certain file formats
        if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
            echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
            $uploadOk = 0;
        }

        // Check if $uploadOk is set to 0 by an error
        if ($uploadOk == 0) {
            echo "Sorry, your file was not uploaded.";
        } else {
            // If everything is ok, try to upload the file
            if (move_uploaded_file($_FILES['vehicleImage']['tmp_name'], $targetFile)) {
                // Update query with the new vehicle image
                $updateQuery = "UPDATE vehicle SET 
                                vehicleNumber='$vehicleNumber',
                                vehicleModule='$vehicleModule',
                                location='$location',
                                ownerName='$ownerName',
                                ownerPhoneNumber='$ownerPhoneNumber',
                                price='$price',
                                description='$description',
                                vehicleImage='$vehicleImage' 
                                WHERE vehicleId='$vehicleId'";
            } else {
                echo "Sorry, there was an error uploading your file.";
            }
        }
    } else {
        // If no image is uploaded, update the record without the image
        $updateQuery = "UPDATE vehicle SET 
                        vehicleNumber='$vehicleNumber',
                        vehicleModule='$vehicleModule',
                        location='$location',
                        ownerName='$ownerName',
                        ownerPhoneNumber='$ownerPhoneNumber',
                        price='$price',
                        description='$description'
                        WHERE vehicleId='$vehicleId'";
    }

    // Run the update query
    if (mysqli_query($conn, $updateQuery)) {
        header("Location: vehicles.php"); // Redirect after successful update
        exit();
    } else {
        echo "Error updating record: " . mysqli_error($conn);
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
    
    <title>Edit Vehicle</title>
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
                    <h1>Edit Vehicle</h1>
                    <ul class="breadcrumb">
                        <li>
                            <a href="dashboard.php">Dashboard</a>
                        </li>
                        <li><i class='bx bx-chevron-right'></i></li>
                        <li>
                            <a class="active" href="#">Edit Vehicle</a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- VEHICLE FORM -->
            <div class="table-data">
                <div class="order">
                    <form action="edit_vehicle.php?vehicleId=<?php echo $vehicle['vehicleId']; ?>" method="POST" enctype="multipart/form-data">
                        <!-- Include vehicleId as hidden field -->
                        <input type="hidden" name="vehicleId" value="<?php echo htmlspecialchars($vehicle['vehicleId']); ?>">

                        <table>
                            <tr>
                                <td><label for="vehicleNumber">Vehicle Number:</label></td>
                                <td><input type="text" name="vehicleNumber" value="<?php echo htmlspecialchars($vehicle['vehicleNumber']); ?>" required readonly></td>
                            </tr>
                            <tr>
                                <td><label for="vehicleModule">Vehicle Module:</label></td>
                                <td><input type="text" name="vehicleModule" value="<?php echo htmlspecialchars($vehicle['vehicleModule']); ?>" required></td>
                            </tr>
                            <tr>
                                <td><label for="location">Location:</label></td>
                                <td><input type="text" name="location" value="<?php echo htmlspecialchars($vehicle['location']); ?>" required></td>
                            </tr>
                            <tr>
                                <td><label for="ownerName">Owner Name:</label></td>
                                <td><input type="text" name="ownerName" value="<?php echo htmlspecialchars($vehicle['ownerName']); ?>" required></td>
                            </tr>
                            <tr>
                                <td><label for="ownerPhoneNumber">Owner Phone Number:</label></td>
                                <td><input type="text" name="ownerPhoneNumber" value="<?php echo htmlspecialchars($vehicle['ownerPhoneNumber']); ?>" required></td>
                            </tr>
                            <tr>
                                <td><label for="price">Price:</label></td>
                                <td><input type="text" name="price" value="<?php echo htmlspecialchars($vehicle['price']); ?>" required></td>
                            </tr>
                            <tr>
                                <td><label for="description">Description:</label></td>
                                <td><textarea name="description" required><?php echo htmlspecialchars($vehicle['description']); ?></textarea></td>
                            </tr>
                            <tr>
                                <td><label for="vehicleImage">Vehicle Image:</label></td>
                                <td><input type="file" name="vehicleImage" accept="image/*"><br><small>Leave empty if you do not want to change the image.</small></td>
                            </tr>
                            <tr>
                                <td colspan="2">
                                    <button type="submit">Update Vehicle</button>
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
mysqli_close($conn);
?>
