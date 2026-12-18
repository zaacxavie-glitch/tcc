<?php
include "header_process.php";
?>
<!DOCTYPE html>
<html lang="zxx">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="stylesheet" href="assets/css/swiper-bundle.min.css">
    <link rel="stylesheet" href="assets/css/scrollCue.css">
    <link rel="stylesheet" href="assets/css/tabler-icons.min.css">
    <link rel="stylesheet" href="assets/css/britti-sans-trial.css">
    <link rel="stylesheet" href="assets/css/style.css">

     <?php if (!empty($favicon)): ?>
      <link rel="icon" href="<?= htmlspecialchars($favicon); ?>" type="image/<?= pathinfo($favicon, PATHINFO_EXTENSION); ?>">
    <?php endif; ?>
    <title><?= htmlspecialchars($bank_name) ?> - About Us</title>

    <style>
        :root {
            --primary-color: #004d9b !important;
            --secondary-color: #0d3990 !important;
            --dark-bg-color: #001a3a !important;
            --accent-color: #ffffff !important;
            --form-bg-color: #002f6c !important;
            --light-bg: #f5f7fa !important;
        }

        /* ===== GLOBAL OVERRIDES WITH !important ===== */

        /* Dark Backgrounds */
        .bg-dark-div, .navbar, .footer-area, .pay-support-area, .countries-area, .page-banner-area {
            background-color: #001a3a !important;
        }

        /* Primary Buttons */
        .default-btn {
            background-color: #004d9b !important;
            border-color: #004d9b !important;
            color: #ffffff !important;
            border-radius: 50px !important;
            padding: 14px 32px !important;
            font-weight: 600 !important;
            transition: all 0.3s ease !important;
        }

        .default-btn:hover {
            background-color: #0d3990 !important;
            border-color: #0d3990 !important;
            color: #ffffff !important;
            transform: translateY(-2px) !important;
            box-shadow: 0 4px 15px rgba(0, 77, 155, 0.4) !important;
        }

        .default-btn.active {
            background-color: #ffffff !important;
            border-color: #ffffff !important;
            color: #004d9b !important;
            font-weight: 700 !important;
        }

        .default-btn.active:hover {
            background-color: #e8f0fe !important;
            border-color: #e8f0fe !important;
            color: #0d3990 !important;
        }

        /* Accents & Icons */
        .text-warning2, .ti-star-filled {
            color: #ffc107 !important;
        }

        .icon {
            background-color: rgba(0, 77, 155, 0.08) !important;
        }

        .features-single-item2 .icon span, .about-content2 h3 {
            color: #004d9b !important;
        }

        /* Links */
        .nav-link.active, .nav-link:hover {
            color: #ffffff !important;
        }

        .navbar .nav-link {
            color: rgba(255, 255, 255, 0.85) !important;
        }

        /* Mobile Menu */
        .mobile-navbar .offcanvas-body {
            background-color: #ffffff !important;
        }
        .mobile-menu-list.active a {
            color: #004d9b !important;
        }

        /* Page Banner */
        .page-banner-area {
            background: linear-gradient(135deg, #001a3a 0%, #0d3990 100%) !important;
        }
        .page-banner-content h2 {
            color: #ffffff !important;
            font-size: 2.8rem !important;
            font-weight: 800 !important;
        }
        .page-banner-content ul li {
            color: rgba(255, 255, 255, 0.8) !important;
        }
        .page-banner-content ul li.active {
            color: #ffffff !important;
            font-weight: 600 !important;
        }
        .page-banner-content ul li a {
            color: rgba(255, 255, 255, 0.8) !important;
        }
        .page-banner-content ul li a:hover {
            color: #ffffff !important;
        }

        /* Titles Underlines */
        .main-title .under-line {
            background-image: linear-gradient(to top, #004d9b 25%, rgba(255, 255, 255, 0) 40%) !important;
        }

        /* Top titles */
        .top-title {
            color: #004d9b !important;
        }

        /* Fun fact numbers */
        .fun-fact-single-item h2 {
            color: #ffffff !important;
        }

        /* Features cards */
        .features-area-two {
            background-color: #f5f7fa !important;
            background-image: none !important;
        }

        .features-single-item2 {
            background: #ffffff !important;
            border-radius: 16px !important;
            border: 1px solid #e8edf3 !important;
            transition: all 0.3s ease !important;
        }

        .features-single-item2:hover {
            box-shadow: 0 10px 30px rgba(0, 77, 155, 0.1) !important;
            border-color: #004d9b !important;
            transform: translateY(-5px) !important;
        }

        .features-single-item2 h3 {
            color: #004d9b !important;
        }

        .features-single-item2 .icon i {
            color: #004d9b !important;
        }

        /* About section icons */
        .about-content2 .icon {
            background-color: rgba(0, 77, 155, 0.08) !important;
        }

        /* CTA Section */
        .contact-us-area .bg-img {
            background-image: none !important;
            background: linear-gradient(135deg, #004d9b, #0d3990) !important;
        }

        .contact-us-area .top-title {
            color: rgba(255, 255, 255, 0.8) !important;
        }

        .contact-us-area .main-title {
            color: #ffffff !important;
        }

        .contact-us-area .main-title .under-line {
            background-image: linear-gradient(to top, rgba(255, 255, 255, 0.4) 25%, rgba(255, 255, 255, 0) 40%) !important;
        }

        /* Footer */
        .footer-area {
            background-color: #001a3a !important;
        }

        .footer-single-widget h3 {
            color: #ffffff !important;
        }

        .footer-single-widget p,
        .footer-single-widget a {
            color: rgba(255, 255, 255, 0.75) !important;
        }

        .footer-single-widget a:hover {
            color: #ffffff !important;
        }

        /* Back to top */
        #backtotop {
            background-color: #004d9b !important;
        }

        /* Text overrides */
        .text-secondary {
            color: #a0a0a0 !important;
        }
        .about-content2 p, .features-content p {
            color: #333 !important;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 991px) {
            .page-banner-content h2 {
                font-size: 2.2rem !important;
            }
            .about-content2 .d-flex.gap-30 {
                flex-direction: column !important;
                gap: 20px !important;
            }
        }

        @media (max-width: 767px) {
            .page-banner-content h2 {
                font-size: 1.8rem !important;
            }
            .about-content2 {
                margin-left: 0 !important;
                margin-top: 20px !important;
            }
        }

        @media (max-width: 575px) {
            .page-banner-content h2 {
                font-size: 1.5rem !important;
            }
        }
    </style>
</head>

<body>
    <div id="preloader">
        <div class="preloader">
            <img src="<?= htmlspecialchars($brand_logo) ?>" alt="preloader">
        </div>
    </div>

    <!-- ===== NAVBAR ===== -->
    <nav class="navbar navbar-expand-lg bg-dark-div style-two position-sticky top-0" id="navbar">
        <div class="container mw-1690">
            <div class="d-flex align-items-center">
                <a class="navbar-brand me-100" href="index.php">
                    <img src="<?= htmlspecialchars($brand_logo) ?>" width="100" height="100" class="main-logo" alt="logo">
                    <img src="<?= htmlspecialchars($brand_logo) ?>" width="100" height="100" class="white-logo d-none" alt="white-logo">
                </a>
            </div>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="about-us.php">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="services.php">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact-us.php">Contact Us</a>
                    </li>
                </ul>
            </div>

            <div class="others-options style-two d-flex align-items-center">
                <div class="gap-40 d-flex">
                    <a href="customer/login.php" class="text-decoration-none text-white">Login</a>
                </div>
                <a href="customer/register.php" class="default-btn active d-none d-sm-inline-block shadow-none border-0">
                    <div class="d-flex align-items-center gap-10">Register</div>
                </a>
                <a class="navbar-toggler" data-bs-toggle="offcanvas" href="#offcanvasExample" role="button" aria-controls="offcanvasExample">
                    <span class="burger-menu">
                        <span class="top-bar"></span>
                        <span class="middle-bar"></span>
                        <span class="bottom-bar"></span>
                    </span>
                </a>
            </div>
        </div>
    </nav>

    <!-- ===== MOBILE MENU ===== -->
    <div class="mobile-navbar offcanvas offcanvas-end border-0" tabindex="-1" id="offcanvasExample">
        <div class="offcanvas-header">
            <div>
                <a href="index.php" class="logo d-inline-block">
                    <img src="<?= htmlspecialchars($brand_logo) ?>" alt="logo">
                </a>
            </div>
            <button type="button" class="btn-close opacity-1" data-bs-dismiss="offcanvas" aria-label="Close">
                <i class="ti ti-x"></i>
            </button>
        </div>
        <div class="offcanvas-body">
            <ul class="mobile-menu">
                <li class="mobile-menu-list"><a href="index.php">Home</a></li>
                <li class="mobile-menu-list active border-bottom"><a href="about-us.php" class="nav-link">About Us</a></li>
                <li class="mobile-menu-list"><a href="services.php">Services</a></li>
                <li class="mobile-menu-list without-icon border-bottom"><a href="contact-us.php" class="nav-link">Contact Us</a></li>
                <li class="mobile-menu-list without-icon border-bottom"><a href="customer/login.php" class="nav-link">Login</a></li>
                <li class="mobile-menu-list without-icon border-bottom"><a href="customer/register.php" class="nav-link">Register</a></li>
            </ul>
        </div>
    </div>

    <!-- ===== PAGE BANNER ===== -->
    <div class="page-banner-area ptb-100 bg-dark-div position-relative z-1">
        <div class="container mw-1690">
            <div class="page-banner-content text-center">
                <h2 class="text-white">About Us</h2>
                <ul class="d-flex justify-content-center align-items-center list-unstyled gap-2 mb-0">
                    <li><a href="index.php" class="text-decoration-none text-white">Home</a></li>
                    <li><i class="ti ti-chevron-right text-white"></i></li>
                    <li class="active">About Us</li>
                </ul>
            </div>
        </div>
        <img src="assets/images/shape5.png" class="position-absolute top-0 start-0 d-none d-xl-inline-block transform-unset" alt="shape">
        <img src="assets/images/shape6.png" class="position-absolute bottom-0 start-0 end-0 mx-auto d-none d-xl-inline-block shape6 transform-unset" alt="shape">
    </div>

    <!-- ===== ABOUT SECTION ===== -->
    <div class="about-area ptb-120">
        <div class="container mw-1690">
            <div class="row align-items-center g-4">
                <div class="col-lg-6">
                    <div class="about-img h-100 reveal">
                        <img src="assets/images/about-img2.jpg" class="h-100 object-fit-cover rounded-4" alt="about-img">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about-content2 ms-lg-4" data-cues="slideInUp" data-duration="900">
                        <span class="top-title">Who We Are</span>
                        <h2 class="main-title">Your Trusted Partner For <span class="under-line">Banking</span> And Financial Services</h2>
                        <p><?= htmlspecialchars($bank_name) ?> was founded with a simple mission: to make managing your money straightforward, secure, and accessible to everyone. We combine the reliability of traditional banking with modern digital convenience.</p>
                        <p>Whether you're opening your first current account, saving for a home, applying for a mortgage, or managing your family's finances, our platform provides the tools, security, and support you need to achieve your goals.</p>

                        <div class="d-flex gap-30 mt-4">
                            <div class="d-flex align-items-center gap-15">
                                <div class="icon rounded-circle d-flex align-items-center justify-content-center" style="width: 50px !important; height: 50px !important; background: linear-gradient(135deg, #004d9b, #0d3990) !important;">
                                    <i class="ti ti-shield-lock fs-24 text-white"></i>
                                </div>
                                <div>
                                    <h5 class="mb-1" style="color: #004d9b !important;">Secure Banking</h5>
                                    <p class="mb-0 fs-14">Protected deposits</p>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-15">
                                <div class="icon rounded-circle d-flex align-items-center justify-content-center" style="width: 50px !important; height: 50px !important; background: linear-gradient(135deg, #004d9b, #0d3990) !important;">
                                    <i class="ti ti-users fs-24 text-white"></i>
                                </div>
                                <div>
                                    <h5 class="mb-1" style="color: #004d9b !important;">Customer First</h5>
                                    <p class="mb-0 fs-14">24/7 dedicated support</p>
                                </div>
                            </div>
                        </div>

                        <a href="customer/register.php" class="default-btn shadow-none border-0 mt-5">
                            Open An Account
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== MISSION / VISION / VALUES ===== -->
    <div class="features-area-two ptb-120">
        <div class="container mw-1690">
            <div class="row g-4 justify-content-center">
                <div class="col-lg-4 col-md-6">
                    <div class="features-single-item2 h-100 shadow-sm">
                        <h3>Our Mission</h3>
                        <p>To provide accessible, transparent, and secure banking services that empower individuals and families to manage their finances with confidence and ease.</p>
                        <div class="icon mt-4">
                            <i class="ti ti-target fs-40"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="features-single-item2 h-100 shadow-sm">
                        <h3>Our Vision</h3>
                        <p>To become the most trusted banking partner for customers worldwide, delivering innovative financial solutions that help people build a brighter financial future.</p>
                        <div class="icon mt-4">
                            <i class="ti ti-eye fs-40"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="features-single-item2 h-100 shadow-sm">
                        <h3>Our Values</h3>
                        <p>Transparency, security, and customer focus. We believe in clear pricing with no hidden fees, bank-grade protection, and putting our customers' needs first in everything we do.</p>
                        <div class="icon mt-4">
                            <i class="ti ti-heart-handshake fs-40"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== STATS ===== -->
    <div class="fun-fact-area pt-100 pb-75 bg-dark-div">
        <div class="container mw-1690">
            <div class="row g-4" data-cues="slideInUp" data-duration="900">
                <div class="col-xl-3 col-sm-6">
                    <div class="fun-fact-single-item d-flex align-items-center style-two gap-20">
                        <div class="flex-shrink-0">
                            <h2 style="color: #ffffff !important;">2<span>M+</span></h2>
                        </div>
                        <div class="flex-grow-1">
                            <p class="text-white">Happy Customers</p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6">
                    <div class="fun-fact-single-item d-flex align-items-center style-two gap-20">
                        <div class="flex-shrink-0">
                            <h2 style="color: #ffffff !important;">50<span>+</span></h2>
                        </div>
                        <div class="flex-grow-1">
                            <p class="text-white">Countries Served</p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6">
                    <div class="fun-fact-single-item d-flex align-items-center style-two gap-20">
                        <div class="flex-shrink-0">
                            <h2 style="color: #ffffff !important;">99<span>.9%</span></h2>
                        </div>
                        <div class="flex-grow-1">
                            <p class="text-white">System Uptime</p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6">
                    <div class="fun-fact-single-item d-flex align-items-center style-two gap-20">
                        <div class="flex-shrink-0">
                            <h2 style="color: #ffffff !important;">24<span>/7</span></h2>
                        </div>
                        <div class="flex-grow-1">
                            <p class="text-white">Customer Support</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== CTA ===== -->
    <div class="contact-us-area ptb-120">
        <div class="container mw-1690">
            <div class="bg-img ptb-120 rounded-5 position-relative z-1 px-4">
                <div class="text-center" data-cues="slideInUp" data-duration="900">
                    <span class="top-title">Ready To Get Started?</span>
                    <h2 class="main-title mw-1055 mx-auto">Join Thousands Of Customers Who Trust <?= htmlspecialchars($bank_name) ?> With Their <span class="under-line">Financial</span> Future</h2>
                    <div class="d-flex gap-30 flex-wrap justify-content-center mt-4">
                        <a href="customer/register.php" class="default-btn shadow-none border-0 active" style="background-color: #ffffff !important; color: #004d9b !important;">Open Free Account</a>
                        <a href="customer/login.php" class="default-btn shadow-none border-0 border-btn" style="background-color: transparent !important; border: 2px solid #ffffff !important; color: #ffffff !important;">Log In</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== FOOTER ===== -->
    <div class="footer-area bg-dark-div pb-120">
        <div class="container mw-1690">
            <div class="row g-4" data-cues="slideInUp" data-duration="900">
                <div class="col-lg-4 col-sm-6">
                    <div class="footer-single-widget">
                        <a href="index.php" class="d-inline-block mb-4">
                            <img src="<?= htmlspecialchars($brand_logo) ?>" width="100" height="100" alt="white-logo">
                        </a>
                        <p class="text-white">Trusted banking services with transparent rates, secure accounts, and dedicated customer support — helping you manage your money with confidence.</p>
                        <ul class="p-0 mb-0 mt-4 list-unstyled social-link d-flex gap-10 align-items-center">
                            <li class="mb-0"><span class="text-white">Follow Us:</span></li>
                            <li class="mb-0"><a href="#" target="_blank"><i class="ti ti-brand-facebook"></i></a></li>
                            <li class="mb-0"><a href="#" target="_blank"><i class="ti ti-brand-instagram"></i></a></li>
                            <li class="mb-0"><a href="#" target="_blank"><i class="ti ti-brand-x"></i></a></li>
                            <li class="mb-0"><a href="#" target="_blank"><i class="ti ti-brand-linkedin"></i></a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6">
                    <div class="footer-single-widget">
                        <h3>Quick Links</h3>
                        <ul class="import-link p-0 m-0 list-unstyled">
                            <li><a href="about-us.php">About Us</a></li>
                            <li><a href="services.php">Current Accounts</a></li>
                            <li><a href="services.php">Savings</a></li>
                            <li><a href="services.php">Mortgages</a></li>
                            <li><a href="services.php">Loans & Credit</a></li>
                            <li><a href="contact-us.php">Support</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6">
                    <div class="footer-single-widget">
                        <h3>Get In Touch</h3>
                        <ul class="p-0 m-0 list-unstyled info-list">
                            <li class="d-flex">
                                <div class="flex-shrink-0"><i class="ti ti-map-pin-filled"></i></div>
                                <div class="flex-grow-1">
                                    <h6>Location</h6>
                                    <p><?= htmlspecialchars($company_address) ?></p>
                                </div>
                            </li>
                            <li class="d-flex">
                                <div class="flex-shrink-0"><i class="ti ti-mail-filled"></i></div>
                                <div class="flex-grow-1">
                                    <h6>Email</h6>
                                    <a href="mailto:<?= htmlspecialchars($email) ?>"><span><?= htmlspecialchars($email) ?></span></a>
                                </div>
                            </li>
                            <li class="d-flex">
                                <div class="flex-shrink-0"><i class="ti ti-phone-filled"></i></div>
                                <div class="flex-grow-1">
                                    <h6>Phone</h6>
                                    <a href="tel:<?= htmlspecialchars($phone) ?>"><?= htmlspecialchars($phone) ?></a>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <button type="button" id="backtotop" style="background-color: #004d9b !important;">
        <i class="ti ti-arrow-narrow-up"></i>
    </button>

    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/swiper-bundle.min.js"></script>
    <script src="assets/js/scrollCue.min.js"></script>
    <script src="assets/js/fslightbox.js"></script>
    <script src="assets/js/ukiyo.min.js"></script>
    <script src="assets/js/lenis.js"></script>
    <script src="assets/js/gsap.min.js"></script>
    <script src="assets/js/ScrollTrigger.min.js"></script>
    <script src="assets/js/custom.js"></script>
    <?php if (!empty($settings['live_chat_code'])): ?>
        <?= $settings['live_chat_code']; ?>
    <?php endif; ?>
</body>

</html>