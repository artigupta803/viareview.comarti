<!DOCTYPE html>
<html lang="en">

<!-- Mirrored from www.viareview.com/Identity/Account/Login by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 19 Feb 2025 07:51:13 GMT -->
<!-- Added by HTTrack -->
<meta http-equiv="content-type" content="text/html;charset=utf-8" /><!-- /Added by HTTrack -->

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Log in - ViaReview</title>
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
                            <li> <a href="../../contact-us.php">Contact Us</a> </li>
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


    <div class="featured-image">
        <div class="container">
            <div class="row">
                <div class="col-sm-5 offset-sm-2 mt-sm-5">
                    <div class="loginBox">

                        <form action="./login_query.php" method="POST">
                            <h3 class="mb-5">Log in to Viareview Business</h3>

                            <div class="mb-3">
                                <input class="form-control" placeholder="Work Email" type="email" name="email" value="" />
                                <!-- <span class="text-danger field-validation-valid" data-valmsg-for="Input.Email" data-valmsg-replace="true"></span> -->
                            </div>

                            <div class="mb-3">
                                <input class="form-control text-dark" placeholder="Password" type="password" name="password" />
                                <!-- <span class="text-danger field-validation-valid" data-valmsg-for="Input.Password" data-valmsg-replace="true"></span> -->
                            </div>

                            <div class="mb-3">
                                <a id="forgot-password" href="ForgotPassword.php">Forgot Password</a>
                                <a class="float-end text-dark" href="">Show Password</a>
                            </div>

                            <div>

                                <button type="submit" class="btn login">Log in</button>
                            </div>


                            <div class="position-relative my-3">
                                <hr />
                                <span class="position-absolute or">or</span>
                            </div>
                            <div>
                                <a class="btn" onclick="window.open();"><img src="../../images/admin/g-icon.png" width="20" /> Log in with Google</a>
                            </div>


                            <input name="__RequestVerificationToken" type="hidden" value="CfDJ8A4U_fgUk51ItD6K2jThFprHUHp60JalbilX5HND06YYwXk56bTNzYeU-9XTOUbqldFGAU5dH861m2jD2IISXk3od-6Ogxqu5zquEH-BM_fjCGDOs2RiFV8M9OWog3vhGsLh0m0UNy8EgJIrEi7cLN4" />
                        </form>



                    </div>
                </div>
                <!--<div class="col-sm-5">
                    <img src="images/admin/login-bg.png" class="img-fluid" />
                </div>-->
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

<!-- Mirrored from www.viareview.com/Identity/Account/Login by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 19 Feb 2025 07:51:14 GMT -->

</html>