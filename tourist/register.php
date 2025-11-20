<?php include('../db/db.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css?family=Montserrat|Ubuntu|Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/styles.css">
    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="../css/style.css" rel="stylesheet">
    
    <title>Tourist Registration</title>
</head>
<body>
    <!-- Navbar (optional) -->
    <div class="container-fluid position-relative nav-bar p-0">
        <div class="container-lg position-relative p-0 px-lg-3" style="z-index: 9;">
            <nav class="navbar navbar-expand-lg bg-light navbar-light shadow-lg py-3 py-lg-0">
                <h1 class="m-0 text-primary">
                    <img src="../img/logoo.png" alt="Logo" style="height: 80px; vertical-align: middle;">
                </h1>
                <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse justify-content-between px-3" id="navbarCollapse">
                    <div class="navbar-nav ml-auto py-0">               
                        <a href="login.php" class="nav-item nav-link">Login</a>
                    </div>
                </div>
            </nav>
        </div>
    </div>

    <!-- Registration Form Start -->
    <div class="container-fluid mt-5">
        <div class="container d-flex justify-content-center">
            <div id="register" class="shadow p-5 bg-light">
                <h2 class="text-center mb-4" style="font-family: 'Montserrat', sans-serif;">Tourist Registration</h2>
                <form action="" method="POST" enctype="multipart/form-data" onsubmit="return validateRegistration();">
                    <div class="form-group">
                        <p>First Name</p>
                        <input type="text" id="firstName" name="firstName" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <p>Last Name</p>
                        <input type="text" id="lastName" name="lastName" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <p>Gender</p>
                        <select id="gender" name="gender" class="form-control" required>
                            <option value="">Select Gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <p>Email</p>
                        <input type="email" id="gmail" name="gmail" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <p>Password</p>
                        <input type="password" id="password" name="password" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <p>Phone Number</p>
                        <input type="text" id="phoneNumber" name="phoneNumber" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <p>Country</p>
                        <select id="country" name="country" class="form-control" required>
                            <option value="">Select Country</option>
                            <option value="Sri Lanka">🇱🇰 Sri Lanka</option>
                            <option value="United States">🇺🇸 United States</option>
                            <option value="United Kingdom">🇬🇧 United Kingdom</option>
                            <option value="India">🇮🇳 India</option>
                            <option value="Australia">🇦🇺 Australia</option>
                            <!-- Add more countries if needed -->
                        </select>
                    </div>
                    <div class="form-group">
                        <p>Profile Image</p>
                        <input type="file" id="profileImage" name="profileImage" class="form-control" accept="image/*" required>
                    </div>
                    <button type="submit" name="register" class="btn btn-primary btn-block mt-4">Register</button>
                    <p class="text-center mt-3"><a href="login.php">Back to Login</a></p>
                </form>
            </div>
        </div>
    </div>
    <!-- Registration Form End -->

    <!-- PHP Script to Handle Registration -->
    <?php
    if (isset($_POST['register'])) {
        $firstName = $_POST['firstName'];
        $lastName = $_POST['lastName'];
        $gender = $_POST['gender'];
        $gmail = $_POST['gmail'];
        $country = $_POST['country'];
        $phoneNumber = $_POST['phoneNumber'];
        $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

        // Handle file upload
        $targetDir = "../uploads/";
        $profileImage = $_FILES['profileImage']['name'];
        $targetFilePath = $targetDir . basename($profileImage);
        $imageFileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));

        // Check if file is an image
        $check = getimagesize($_FILES['profileImage']['tmp_name']);
        if ($check !== false) {
            // Move the file to the uploads directory
            if (move_uploaded_file($_FILES['profileImage']['tmp_name'], $targetFilePath)) {
                // Insert tourist data with profileImage
                $sql = "INSERT INTO tourist (firstName, lastName, gender, gmail, country, phoneNumber, password, profileImage) 
                        VALUES ('$firstName', '$lastName', '$gender', '$gmail', '$country', '$phoneNumber', '$password', '$profileImage')";

                if ($conn->query($sql) === TRUE) {
                    echo "Registration successful!";
                } else {
                    echo "Error: " . $sql . "<br>" . $conn->error;
                }
            } else {
                echo "Sorry, there was an error uploading your file.";
            }
        } else {
            echo "File is not an image.";
        }
    }
    ?>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
    <script>
        function validateRegistration() {
            const firstname = document.getElementById('firstName').value;
            const lastname = document.getElementById('lastName').value;
            const gmail = document.getElementById('gmail').value;
            const password = document.getElementById('password').value;
            const phoneNumber = document.getElementById('phoneNumber').value;
            const country = document.getElementById('country').value;
            const gender = document.getElementById('gender').value;
            const validEmail = /^([A-Za-z0-9_\-\.])+\@([A-Za-z0-9_\-\.])+\.([A-Za-z]{2,4})$/;

            if (!firstname || !lastname) {
                alert('Please enter your full name.');
                return false;
            } else if (!gender) {
                alert('Please select your gender.');
                return false;
            } else if (!gmail) {
                alert('Please enter your email.');
                return false;
            } else if (!validEmail.test(gmail)) {
                alert('Please enter a valid email address.');
                return false;
            } else if (!password) {
                alert('Please enter a password.');
                return false;
            } else if (!phoneNumber) {
                alert('Please enter your phone number.');
                return false;
            } else if (!country) {
                alert('Please select your country.');
                return false;
            } else {
                return true;
            }
        }
    </script>
</body>
</html>
