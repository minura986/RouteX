<?php
// Include the database connection file
include('../db/db.php');

// Start the session to keep track of user login
session_start();

// Assuming guide's ID is stored in session
$guideid = $_SESSION['guideid'];

// Check if the form is submitted for updating the profile
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve the POST data and sanitize it
    $firstName = mysqli_real_escape_string($conn, $_POST['firstName']);
    $lastName = mysqli_real_escape_string($conn, $_POST['lastName']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $gmail = mysqli_real_escape_string($conn, $_POST['gmail']);
    $country = mysqli_real_escape_string($conn, $_POST['country']);
    $phoneNumber = mysqli_real_escape_string($conn, $_POST['phoneNumber']);
    $language = mysqli_real_escape_string($conn, $_POST['language']);

    // Check if a new profile image is uploaded
    if (isset($_FILES['profileImage']) && $_FILES['profileImage']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['profileImage']['tmp_name'];
        $fileName = $_FILES['profileImage']['name'];
        $fileSize = $_FILES['profileImage']['size'];
        $fileType = $_FILES['profileImage']['type'];
        $fileNameCmps = explode(".", $fileName);
        $fileExtension = strtolower(end($fileNameCmps));

        // Allowed file types (you can adjust this based on your needs)
        $allowedfileExtensions = array('jpg', 'png', 'jpeg');

        if (in_array($fileExtension, $allowedfileExtensions)) {
            // Set a unique file name
            $newFileName = $guideid . "_" . time() . '.' . $fileExtension;

            // Directory where the file will be moved
            $uploadFileDir = '../guide/uploads/';
            $dest_path = $uploadFileDir . $newFileName;

            // Move the uploaded file to the uploads directory
            if (move_uploaded_file($fileTmpPath, $dest_path)) {
                // Update the profileImage field in the database
                $sqlImageUpdate = "UPDATE guide SET profileImage='$newFileName' WHERE guideid='$guideid'";
                mysqli_query($conn, $sqlImageUpdate);
                echo "<script>alert('Profile image updated successfully!');</script>";
            } else {
                echo "<script>alert('Error moving the uploaded file.');</script>";
            }
        } else {
            echo "<script>alert('Invalid file type. Only JPG, JPEG, and PNG are allowed.');</script>";
        }
        
    }
// Get guide ID from session or request
$guideId = $_SESSION['guideid'] ?? $_GET['id'];

// Fetch guide details
$sql = "SELECT * FROM guide WHERE guideid = ? AND isVerified = 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $guideId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $guide = $result->fetch_assoc();
    // Display guide profile
} else {
    echo "Profile not available or guide is not verified.";
}

    // Update the guide's profile information in the database
    $sql = "UPDATE guide SET 
            firstName='$firstName', 
            lastName='$lastName', 
            gender='$gender', 
            gmail='$gmail', 
            country='$country', 
            phoneNumber='$phoneNumber',
            language='$language'
            WHERE guideid='$guideid'";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Profile updated successfully!');</script>";
    } else {
        echo "Error updating profile: " . mysqli_error($conn);
    }
}

// Fetch the guide's current profile information
$sql = "SELECT * FROM guide WHERE guideid='$guideid'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    $guide = mysqli_fetch_assoc($result);
} else {
    echo "No profile found!";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Montserrat|Ubuntu|Poppins:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/styles.css">
    <!-- Customized Bootstrap Stylesheet -->
    <link href="../css/style.css" rel="stylesheet">
    <title>Guide Profile</title>

    <style>
        #profileImage {
            display: none; /* Hide the file input field */
        }
        .profile-pic {
            cursor: pointer;
            width: 150px;
            height: 150px;
            border-radius: 50%;
        }
    </style>
</head>
<body>
        <!-- Navbar -->
        <?php include('navbar.php'); ?>

    <!-- Profile Form Start -->
    <div class="container-fluid mt-5">
        <div class="container d-flex justify-content-center">
            <div class="shadow p-5 bg-light" style="width: 100%; max-width: 800px;">
                <h2 class="text-center mb-4" style="font-family: 'Montserrat', sans-serif;">Guide Profile</h2>
                <?php if ($guide['isVerified'] == 1) : ?>
    <div class="text-center mb-4 position-relative">
            <img src="../guide/uploads/<?php echo $guide['profileImage']; ?>" alt="Profile Image" class="profile-pic" id="profile-pic">
             <span class="verified-icon" style="position: absolute; bottom: 10px; right: 10px;">
            <i class="fas fa-check-circle" style="color: green; font-size: 24px;"></i>
             </span>
         </div>
        <?php else : ?>
            <p class="text-center">Your profile is under review</p>
        <?php endif; ?>

                <form method="POST" action="" enctype="multipart/form-data" id="profileForm">
                    <div class="form-group">
                        <label for="firstName">First Name:</label>
                        <input type="text" id="firstName" name="firstName" class="form-control" value="<?php echo $guide['firstName']; ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="lastName">Last Name:</label>
                        <input type="text" id="lastName" name="lastName" class="form-control" value="<?php echo $guide['lastName']; ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="gender">Gender:</label>
                        <select id="gender" name="gender" class="form-control" required>
                            <option value="Male" <?php if ($guide['gender'] == 'Male') echo 'selected'; ?>>Male</option>
                            <option value="Female" <?php if ($guide['gender'] == 'Female') echo 'selected'; ?>>Female</option>
                            <option value="Other" <?php if ($guide['gender'] == 'Other') echo 'selected'; ?>>Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="gmail">Gmail:</label>
                        <input type="email" id="gmail" name="gmail" class="form-control" value="<?php echo $guide['gmail']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="country">Country:</label>
                        <input type="text" id="country" name="country" class="form-control" value="<?php echo $guide['country']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="phoneNumber">Phone Number:</label>
                        <input type="text" id="phoneNumber" name="phoneNumber" class="form-control" value="<?php echo $guide['phoneNumber']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="language">Language:</label>
                        <select id="language" name="language" class="form-control" required>
                            <option value="English" <?php if ($guide['language'] == 'English') echo 'selected'; ?>>English</option>
                            <option value="Spanish" <?php if ($guide['language'] == 'Spanish') echo 'selected'; ?>>Spanish</option>
                            <option value="French" <?php if ($guide['language'] == 'French') echo 'selected'; ?>>French</option>
                            <option value="Chinese" <?php if ($guide['language'] == 'Chinese') echo 'selected'; ?>>Chinese</option>
                            <option value="Arabic" <?php if ($guide['language'] == 'Arabic') echo 'selected'; ?>>Arabic</option>
                        </select>
                    </div>
                    <input type="file" id="profileImage" name="profileImage" class="form-control">
                    <button type="submit" class="btn btn-primary btn-block">Update Profile</button>
                </form>
            </div>
        </div>
    </div>
    <!-- Profile Form End -->

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>

    <script>
        // When the profile image is clicked, trigger the file input click
        document.getElementById('profile-pic').addEventListener('click', function() {
            document.getElementById('profileImage').click();
        });

        // When a file is selected, automatically submit the form
        document.getElementById('profileImage').addEventListener('change', function() {
            document.getElementById('profileForm').submit();
        });
    </script>
</body>
</html>
