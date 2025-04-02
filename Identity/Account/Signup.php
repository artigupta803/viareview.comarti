<!DOCTYPE html>
<html lang="en">

<!-- Mirrored from www.viareview.com/Identity/Account/Signup by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 19 Feb 2025 07:51:13 GMT -->
<!-- Added by HTTrack -->
<meta http-equiv="content-type" content="text/html;charset=utf-8" /><!-- /Added by HTTrack -->

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Signup - ViaReview</title>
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
                            <li> <a href="../../about-us.php">About Us</a> </li>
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
                                <li> <a href="../../about-us.php">About Us</a> </li>
                                <li> <a href="../../contact-us.php">Contact Us</a> </li>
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
include("../../database/config.php");

if (isset($_POST['submit'])) {
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password = mysqli_real_escape_string($con, $_POST['password']);
    $cpassword = mysqli_real_escape_string($con, $_POST['cpassword']);

    if (empty($email)) {
        echo "<script>alert('Please fill the email');</script>";
    } elseif (empty($password)) {
        echo "<script>alert('Please fill the password');</script>";
    } elseif ($password != $cpassword) {
        echo "<script>alert('Password and Confirm password do not match');</script>";
    } else {
        // Check if email already exists
        $check_email = "SELECT * FROM `user` WHERE `email`= '$email'";
        $data = mysqli_query($con, $check_email);

        if (mysqli_num_rows($data) > 0) {
            echo "<script>alert('Email already exists');</script>";
        } else {
            // Hash password for security
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);
            $chashed_password = password_hash($cpassword, PASSWORD_BCRYPT);

            // Insert new user
            $sql = "INSERT INTO `user`(`email`, `password`,`cpassword`) VALUES ('$email','$hashed_password','$chashed_password')";
            $query = mysqli_query($con, $sql);

            if ($query) {
                echo "<script>alert('Registration successful!'); window.location.href='Login.php';</script>";
            } else {
                echo "<script>alert('Registration failed!');</script>";
            }
        }
    }
}
?>



    <div class="container">
        <h1>Signup</h1>
        <div class="row">
            <div class="col-sm-5 loginBox">
                <form action="" method="post">
                    <h4>Create a new account.</h4>
                    <hr />

                    <!-- <div class="text-danger validation-summary-valid" data-valmsg-summary="true">
                        <ul>
                            <li style="display:none"></li>
                        </ul>
                    </div> -->

                    <div class="mb-3">
                        <label for="Input_Email">Email</label>
                        <input class="form-control" type="email" name="email" />
                        <span class="text-danger"><?php

                                                    if (isset($error1)) {
                                                        echo $error1;
                                                    }
                                                    ?></span>
                    </div>

                    <div class="mb-3">
                        <label for="Input_Password">Password</label>
                        <input class="form-control" type="password" minlength="5" maxlength="20" name="password" />
                        <span class="text-danger"><?php

                                                    if (isset($error2)) {
                                                        echo $error2;
                                                    }
                                                    ?></span>
                    </div>
                    <div class="mb-3">
                        <label for="Input_ConfirmPassword">Confirm password</label>
                        <input class="form-control" type="password" name="cpassword" />
                        <span class="text-danger"><?php

                                                    if (isset($error3)) {
                                                        echo $error3;
                                                    }
                                                    ?></span>
                    </div>
                    <div class="mb-3">
                        <!-- <input type="text"> -->
                        <input type="submit" value="Register" class="btn login" name="submit">
                    </div>



                    <div class="position-relative my-3">
                        <hr />
                        <span class="position-absolute or">or</span>
                    </div>
                    <input name="__RequestVerificationToken" type="hidden" value="CfDJ8A4U_fgUk51ItD6K2jThFproN51WM5mV1O15NX9glyNAXb4Nv7kzesYH4_tVZYS9VndIp9veBpGuIZXWcvnCT4G2Y0up0MBsLjPeDB_HAf6A_iUwQlG5dfSFSnZ02QA8u1OM43ImuAR4YrIMtM1Nb_g" />
                </form>


                <div>
                    <form id="external-account" method="post" class="form-horizontal" action="">
                        <div>
                            <p>
                                <button type="submit" class="btn btn-primary" name="provider" value="Google" title="Log in using your Google account"><img src="../../images/admin/g-icon.png" width="20"> Log in with Google</button>
                            </p>
                        </div>
                        <input name="__RequestVerificationToken" type="hidden" value="CfDJ8A4U_fgUk51ItD6K2jThFproN51WM5mV1O15NX9glyNAXb4Nv7kzesYH4_tVZYS9VndIp9veBpGuIZXWcvnCT4G2Y0up0MBsLjPeDB_HAf6A_iUwQlG5dfSFSnZ02QA8u1OM43ImuAR4YrIMtM1Nb_g" />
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

<!-- Mirrored from www.viareview.com/Identity/Account/Signup by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 19 Feb 2025 07:51:13 GMT -->

</html>