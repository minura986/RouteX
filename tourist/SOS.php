<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>RouteX</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="keywords" content="Free HTML Templates">
    <meta name="description" content="Free HTML Templates">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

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

    <!-- Custom Styles -->
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }

        .contact-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 20px; /* Adds space between the cards */
            padding: 20px; /* Padding around the container */
        }

        .contact-section {
            background-color: #f9f9f9;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            padding: 20px;
            flex: 1 1 calc(33% - 20px); /* Adjusts the card width and accounts for the gap */
            transition: transform 0.3s;
            max-width: calc(33% - 20px); /* Ensures maximum width */
        }

        .contact-section:hover {
            transform: translateY(-5px);
        }

        .contact-tel img,
        .contact-img img {
            height: 50px;
            margin-right: 10px;
        }

        .contact-icon {
            font-weight: 500;
            margin-right: 10px;
        }

        .contact-img-topic {
            margin-top: 10px;
        }

        .contact-info {
            margin-top: 10px;
        }

        .contact-map iframe {
            border: 0;
            border-radius: 10px;
        }

        @media (max-width: 768px) {
            .contact-section {
                flex: 1 1 calc(100% - 20px); /* Full width for smaller screens */
                max-width: calc(100% - 20px); /* Ensures maximum width */
            }
        }
    </style>
</head>

<body>
    
<?php include '../Header/navbar.php'; ?>

<div class="text-center mb-3 pb-3">
            <h6 class="text-primary text-uppercase" style="letter-spacing: 5px;">SOS</h6>
            <h1>Emergency Services</h1>
        </div>
    <div class="row no-gutters contact-mar">
        <div class="col-xl-12 offset-xl-0 col-lg-12 offset-lg-0 col-md-8 offset-md-2">
            <div class="contact-container fade-in">
                
                <!-- Contact Section 1 -->
                <div class="contact-section">
                    <div class="contact-tel d-flex align-items-center">
                        <img src="https://www.sltda.gov.lk/images/call-icon.png" alt="contact phone icon">
                        <h3>1912</h3>
                    </div>
                    <div class="contact-info">
                        <p>
                            Dial 1912 from any phone within Sri Lanka to access tourism-related information or to speak with a representative. Services, complaints, the information help desk, customer care assistant, and other relevant organizations can all be contacted through this centralized network.
                        </p>
                    </div>
                </div>

                <!-- Contact Section 2 -->
                <div class="contact-section">
                    <div class="contact-img d-flex align-items-center">
                        <img src="https://www.sltda.gov.lk/images/office-icon.png" alt="contact office icon">
                        <h3 class="contact-img-topic">SLTDA Head Office</h3>
                    </div>
                    <div class="contact-info">
                        <div class="mb-3 d-flex w-100">
                            <div class="contact-icon">
                                <img src="https://www.sltda.gov.lk/images/address-icon.png" alt="address icon"> Address
                            </div>
                            <div class="contact-icon-text">No. 80, Galle Road, Colombo 03</div>
                        </div>

                        <div class="mb-3 d-flex w-100">
                            <div class="contact-icon">
                                <img src="https://www.sltda.gov.lk/images/telephone-icon.png" alt="telephone icon"> Telephone
                            </div>
                            <div class="contact-icon-text">
                                <a href="tel:+94112426800">+94 112426800</a> /
                                <a href="tel:+94112426900">+94 112426900</a> /
                                <a href="tel:+94112437055">2437055</a> /
                                <a href="tel:+94112437059">59</a> /
                                <a href="tel:+94112437060">60</a>
                            </div>
                        </div>

                        <div class="mb-3 d-flex w-100">
                            <div class="contact-icon">
                                <img src="https://www.sltda.gov.lk/images/fax-icon.png" alt="fax icon"> Fax
                            </div>
                            <div class="contact-icon-text">+94 112 444165 / 2426984</div>
                        </div>

                        <div class="mb-3 d-flex w-100">
                            <div class="contact-icon">
                                <img src="https://www.sltda.gov.lk/images/email-icon.png" alt="email icon"> Email
                            </div>
                            <div class="contact-icon-text">info@srilanka.travel</div>
                        </div>
                    </div>
                </div>

                <!-- Contact Section 3 -->
                <div class="contact-section">
                    <div class="contact-img d-flex align-items-center">
                        <img src="https://www.sltda.gov.lk/images/police-icon.png" alt="contact police icon">
                        <h3 class="contact-img-topic">Sri Lanka Tourism Police</h3>
                    </div>
                    <div class="contact-info">
                        <div class="mb-3 d-flex w-100">
                            <div class="contact-icon">
                                <img src="https://www.sltda.gov.lk/images/address-icon.png" alt="address icon"> Address
                            </div>
                            <div class="contact-icon-text">80, Galle Road, Colombo 03</div>
                        </div>

                        <div class="mb-3 d-flex w-100">
                            <div class="contact-icon">
                                <img src="https://www.sltda.gov.lk/images/telephone-icon.png" alt="telephone icon"> Telephone
                            </div>
                            <div class="contact-icon-text">
                                <a href="tel:+94112421052">+94 11 242 1052</a>
                            </div>
                        </div>

                        <div class="mb-3 d-flex w-100">
                            <div class="contact-icon">
                                <img src="https://www.sltda.gov.lk/images/fax-icon.png" alt="fax icon"> Fax
                            </div>
                            <div class="contact-icon-text">+94 11 238 22 09</div>
                        </div>

                        <div class="mb-3 d-flex w-100">
                            <div class="contact-icon">
                                <img src="https://www.sltda.gov.lk/images/email-icon.png" alt="email icon"> Email
                            </div>
                            <div class="contact-icon-text">dptd@srilanka.travel</div>
                        </div>
                    </div>
                </div>

                <!-- Emergency Contacts Section -->
                <div class="contact-section">
                    <h3>Emergency Services</h3>
                    <div class="contact-info">
                        <div class="mb-3 d-flex w-100">
                            <div class="contact-icon">
                                <img src="https://www.sltda.gov.lk/images/call-icon.png" alt="call icon"> Report Crimes
                            </div>
                            <div class="contact-icon-text">
                                <a href="tel:0112691500">011-2691500</a>
                            </div>
                        </div>
                        <div class="mb-3 d-flex w-100">
                            <div class="contact-icon">
                                <img src="https://www.sltda.gov.lk/images/call-icon.png" alt="call icon"> Fire & Ambulance Service
                            </div>
                            <div class="contact-icon-text">
                                <a href="tel:0112422222">011-2422222</a>
                            </div>
                        </div>
                        <div class="mb-3 d-flex w-100">
                            <div class="contact-icon">
                                <img src="https://www.sltda.gov.lk/images/call-icon.png" alt="call icon"> Government Information Center
                            </div>
                            <div class="contact-icon-text">
                                <a href="tel:1919">1919</a>
                            </div>
                        </div>
                        <div class="mb-3 d-flex w-100">
                            <div class="contact-icon">
                                <img src="https://www.sltda.gov.lk/images/call-icon.png" alt="call icon"> Ambulance / Fire & Rescue
                            </div>
                            <div class="contact-icon-text">
                                <a href="tel:110">110</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Map Section -->
    <div class="row no-gutters fade-in">
        <div class="col-md-12">
            <div class="contact-map">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d15843.088716323635!2d79.8471345!3d6.9178178!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0xab35aa2a9b50b482!2sSri%20Lanka%20Tourism%20Development%20Authority!5e0!3m2!1sen!2slk!4v1578501461522!5m2!1sen!2slk"
                    width="100%" height="400" allowfullscreen=""></iframe>
            </div>
        </div>
    </div>

      <!-- Template Javascript -->
      <script src="../js/main.js"></script>
</body>

</html>
