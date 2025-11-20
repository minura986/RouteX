<?php
include '../db/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form input data
    $vehicleNumber = $_POST['vehicleNumber'];
    $vehicleModule = $_POST['vehicleModule'];
    $location = $_POST['location'];
    $ownerName = $_POST['ownerName'];
    $ownerPhoneNumber = $_POST['ownerPhoneNumber'];
    $price = $_POST['price'];
    $description = $_POST['description'];

    // Handle image upload
    $targetDir = __DIR__ . "/uploads/"; // Define absolute path for the uploads folder
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true); // Create the directory if it doesn't exist
    }
    $vehicleImage = basename($_FILES["vehicleImage"]["name"]);
    $targetFilePath = $targetDir . $vehicleImage;
    $imageFileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));

    // Check if file is a valid image
    $check = getimagesize($_FILES["vehicleImage"]["tmp_name"]);
    if ($check === false) {
        echo "File is not an image.";
        exit();
    }

    // Allow certain file formats
    $allowedFileTypes = array('jpg', 'png', 'jpeg', 'gif');
    if (!in_array($imageFileType, $allowedFileTypes)) {
        echo "Sorry, only JPG, JPEG, PNG, and GIF files are allowed.";
        exit();
    }

    // Upload image file
    if (!move_uploaded_file($_FILES["vehicleImage"]["tmp_name"], $targetFilePath)) {
        echo "Sorry, there was an error uploading your file.";
        exit();
    }

    // Insert data into the vehicle table
    $query = "INSERT INTO vehicle (vehicleNumber, vehicleModule, location, ownerName, ownerPhoneNumber, price, description, vehicleImage) 
              VALUES ('$vehicleNumber', '$vehicleModule', '$location', '$ownerName', '$ownerPhoneNumber', '$price', '$description', '$vehicleImage')";

    if (mysqli_query($conn, $query)) {
        echo "New vehicle added successfully.";
        // Redirect to the vehicle list after adding
        header("Location: vehicles.php");
        exit();
    } else {
        echo "Error: " . $query . "<br>" . mysqli_error($conn);
    }

    // Close the database connection
    mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Vehicle</title>
    <link href="../css/style.css" rel="stylesheet">
</head>
<body>

<h2>Add New Vehicle</h2>

<form action="add_vehicle.php" method="POST" enctype="multipart/form-data">
    <label for="vehicleNumber">Vehicle Number:</label><br>
    <input type="text" id="vehicleNumber" name="vehicleNumber" required><br><br>

    <label for="vehicleModule">Vehicle Module:</label><br>
    <input type="text" id="vehicleModule" name="vehicleModule" required><br><br>

    <label for="location">Location:</label><br>
    <input type="text" id="location" name="location" required><br><br>

    <label for="ownerName">Owner Name:</label><br>
    <input type="text" id="ownerName" name="ownerName" required><br><br>

    <label for="ownerPhoneNumber">Owner Phone Number:</label><br>
    <input type="text" id="ownerPhoneNumber" name="ownerPhoneNumber" required><br><br>

    <label for="price">Price:</label><br>
    <input type="text" id="price" name="price" required><br><br>

    <label for="description">Description:</label><br>
    <textarea id="description" name="description" required></textarea><br><br>

    <label for="vehicleImage">Vehicle Image:</label><br>
    <input type="file" id="vehicleImage" name="vehicleImage" required><br><br>

    <input type="submit" value="Add Vehicle">
</form>

</body>
</html>
