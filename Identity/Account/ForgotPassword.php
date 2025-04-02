<!DOCTYPE html>
<html lang="en">

<!-- Mirrored from www.viareview.com/Identity/Account/ForgotPassword by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 19 Feb 2025 07:51:26 GMT -->
<!-- Added by HTTrack -->
<meta http-equiv="content-type" content="text/html;charset=utf-8" /><!-- /Added by HTTrack -->

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Forgot your password? - ViaReview</title>
    <link rel="shortcut icon" href="../../images/favicon.png" type="image/x-icon" />
    <!-- Custom styles for this template -->
    <link href="../../css/bootstrap.min.css" rel="stylesheet">
    <link href="../../css/slick-theme.css" rel="stylesheet" type="text/css" />
    <link href="../../css/style.css" rel="stylesheet">
    <link href="../../css/autocomplete.css" rel="stylesheet" />

    <script type="text/javascript" src="../../js/jquery-1.12.3.js"></script>
    <script type="text/javascript" src="../../js/slick.js"></script>
    <script type="text/javascript" src="../../js/global.js"></script>
</head>

<body class="bglight_blue">
    <!--header-->
    <header class="headerCntr">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <div class="logo">
                        <a href="../../index.php">Review </a>
                    </div>
                    <a href="javascript:void(0);" class="mobileMenu"><i class="bi bi-list"></i></a>
                    <!--  / menu box \ -->
                    <nav class="menuBox">
                        <ul>
                            <li> <a href="about-us.php">About Us</a> </li>
                            <li> <a href="contact-us.php">Contact Us</a> </li>
                            <li> <a href="../../index.php" class="slec">Get Listed</a> </li>
                            <li> <a href="../../index.php">Blog</a> </li>

                            <li>
                                <a class="nav-link" href="Signup.php">Signup</a>
                            </li>
                            <li>
                                <a class="nav-link" href="Login.php">Login</a>
                            </li>
                        </ul>
                    </nav>
                    <!--  \ menu box / -->
                    <div class="mobileMenuBox">
                        <div class="menu_div">
                            <div class="mobile_head">
                                <a href="javascript:void(0);" class="close close_modify"><i class="bi bi-x-circle"></i></a>
                            </div>
                            <ul>
                                <li> <a href="about-us.php">About Us</a> </li>
                                <li> <a href="contact-us.php">Contact Us</a> </li>
                                <li> <a href="../../index.php">Get Listed</a> </li>
                                <li> <a href="../../index.php">Blog</a> </li>

                                <li>
                                    <a class="nav-link" href="Signup.php">Signup</a>
                                </li>
                                <li>
                                    <a class="nav-link" href="Login.php">Login</a>
                                </li>



                            </ul>
                        </div>
                    </div>
                    <!--  \ menu box / -->
                    <a href="javascript:void(0);" class="mobileMenu"><span></span></a>
                </div>
            </div>
        </div>
    </header>
    <!--header end-->


    <?php
include '../../database/config.php'; // Database Connection
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../../vendor/autoload.php'; // PHPMailer को लोड करें

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);

    // Check if email exists in user table
    $query = $con->prepare("SELECT * FROM user WHERE email = ?");
    $query->bind_param("s", $email);
    $query->execute();
    $result = $query->get_result();

    if ($result->num_rows > 0) {
        // Generate Token
        $token = bin2hex(random_bytes(50));
        $expiry = date("Y-m-d H:i:s", strtotime("+1 hour")); // 1 घंटे बाद एक्सपायर होगा

        // Store Token in user Table
        $updateQuery = $con->prepare("UPDATE user SET reset_token=?, token_expiry=? WHERE email=?");
        $updateQuery->bind_param("sss", $token, $expiry, $email);
        $updateQuery->execute();

        if ($updateQuery->affected_rows > 0) {
            // Send Reset Link via Email
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'artiguptaflyfair@gmail.com'; // अपना Gmail डालें
                $mail->Password = 'kikd cogu dsou nuhg'; // Gmail App Password डालें
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587;

                // Sender and Recipient
                $mail->setFrom('artiguptaflyfair@gmail.com', 'Your Website Name');
                $mail->addAddress($email);

                // Email Content
                $reset_link = "http://localhost/viareview.com/Identity/Account/reset_password.php?token=$token";
                $mail->isHTML(true);
                $mail->Subject = 'Password Reset Request';
                $mail->Body = "Click <a href='$reset_link'>here</a> to reset your password.";

                $mail->send();
                echo 'Password reset email sent!';
            } catch (Exception $e) {
                echo "Email could not be sent. Error: {$mail->ErrorInfo}";
            }
        } else {
            echo "Failed to store reset token!";
        }
    } else {
        echo "Email not found!";
    }
}
?>

    <div class="page-content">
        <div class="container">

            <div class="row">
                <div class="col-md-12">
                    <h1>Forgot your password?</h1>
                    <h4>Enter your email.</h4>
                    <hr />
                </div>
                <div class="col-md-4 loginBox">
                    
                    <form action="ForgotPassword.php" method="post">
                        <div class="text-danger validation-summary-valid" >
                            <ul>
                                <li style="display:none"></li>
                            </ul>
                        </div>
                        <div class="mb-3">
                            <label for="Input_Email">Email</label>
                            <input class="form-control" type="email" name="email"/>
                            <!-- <span class="text-danger field-validation-valid" data-valmsg-for="Input.Email" data-valmsg-replace="true"></span> -->
                        </div>
                        <button type="submit" class="btn login">Submit</button>
                        <!-- <input name="__RequestVerificationToken" type="hidden" value="CfDJ8A4U_fgUk51ItD6K2jThFpprHYmtZMTfJGek6WPQE1dYcVpUAAcILTG2gdrUnprMp60Fsh3fplLc6I2_o2M8mhR7xSIo8jjgErbN8xzYvacsuhKGZk-oUU4adA139O0AdznqXXurCjoc0VQrSIcUKHE" /> -->
                    </form>
                    

                </div>
            </div>


        </div>
    </div>

    <!--  / footer container \ -->
    <footer class="footerCntr">
        <!--  / footer link box \ -->
        <div class="footer__linkBox">
            <div class="container">
                <div class="row">
                    <div class="col-lg-3 col-md-4 col-6 mobile-bg">
                        <h4>Resources</h4>
                        <ul>
                            <li><a href="../../index.php">Write a Review</a></li>
                            <li><a href="../../index.php">Support</a></li>
                            <li><a href="../../index.php">FAQ</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-3 col-md-4 col-6 mobile-bg">
                        <h4>Company</h4>
                        <ul>
                            <li><a href="../../about-us.php">About Us</a></li>
                            <li><a href="../../contact-us.php">Contact Us</a></li>
                            <li><a href="../../index.php">News</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-3 col-md-4 col-6 mobile-bg">
                        <h4>Business Owners</h4>
                        <ul>
                            <li><a href="../../index.php">Home</a></li>
                            <li><a href="../../index.php">Claim Your Business</a></li>
                            <li><a href="../../index.php">Business Support</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-3 col-md-4 col-6 mobile-bg">
                        <h4>Follow us:</h4>
                        <ul class="social__icons">
                            <li><a href="#" class="insta" rel="nofollow" target="_blank"> </a></li>
                            <li><a href="#" class="facebook" rel="nofollow" target="_blank"> </a></li>
                            <li><a href="#" class="xtwitter" rel="nofollow" target="_blank"> </a></li>
                            <li><a href="#" class="print" rel="nofollow" target="_blank"> </a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <!--  \ footer link box / -->
        <!--  / footer Copyrights box \ -->
        <div class="footer__copyrightBox">
            <div class="container">
                <div class="row">
                    <div class="col-sm-6 text-sm-start text-center">
                        <p>&copy; 2024 ViaReview.com. All Rights Reserved</p>
                    </div>
                </div>
            </div>
        </div>
        <!--  \ footer Copyrights box / -->
    </footer>
    <!--footer end-->

    <script src="../../lib/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../../js/site95be.js?v=4q1jwFhaPaZgr8WAUSrux6hAuh0XDg9kPS3xIVq36I0"></script>


    <script src="../lib/jquery-validation/dist/jquery.validate.js"></script>
    <script src="../lib/jquery-validation-unobtrusive/jquery.validate.unobtrusive.js"></script>




</body>

<!-- Mirrored from www.viareview.com/Identity/Account/ForgotPassword by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 19 Feb 2025 07:51:26 GMT -->

</html>