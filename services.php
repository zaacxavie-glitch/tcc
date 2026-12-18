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
    <title><?= htmlspecialchars($bank_name) ?> - Our Services</title>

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

        .bg-dark-div, .navbar, .footer-area, .pay-support-area, .countries-area, .page-banner-area, .services-area {
            background-color: #001a3a !important;
        }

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

        /* Service Card Styling */
        .services-single-item {
            background-color: #ffffff !important;
            border: 1px solid #e8edf3 !important;
            transition: all 0.3s ease !important;
        }

        .services-single-item:hover {
            transform: translateY(-8px) !important;
            border-color: #004d9b !important;
            box-shadow: 0 15px 40px rgba(0, 77, 155, 0.12) !important;
        }

        .services-single-item h3 {
            color: #1a1a2e !important;
            font-weight: 700 !important;
        }

        .services-single-item p {
            color: #5a6a7e !important;
        }

        .services-single-item .icon {
            background: linear-gradient(135deg, #004d9b, #0d3990) !important;
            color: #ffffff !important;
        }

        .services-single-item .icon i {
            color: #ffffff !important;
        }

        .services-single-item .read-more-btn {
            color: #004d9b !important;
            font-weight: 600 !important;
        }

        .services-single-item .read-more-btn:hover {
            color: #0d3990 !important;
        }

        /* Services area override to light */
        .services-area {
            background-color: #f5f7fa !important;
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

        /* Navbar */
        .navbar .nav-link {
            color: rgba(255, 255, 255, 0.85) !important;
        }

        .nav-link.active, .nav-link:hover {
            color: #ffffff !important;
        }

        /* Mobile Menu */
        .mobile-navbar .offcanvas-body {
            background-color: #ffffff !important;
        }

        .mobile-menu-list.active a {
            color: #004d9b !important;
        }

        /* Top titles */
        .top-title {
            color: #004d9b !important;
        }

        /* Titles Underlines */
        .main-title .under-line {
            background-image: linear-gradient(to top, #004d9b 25%, rgba(255, 255, 255, 0) 40%) !important;
        }

        /* Features area */
        .features-area-two {
            background-color: #ffffff !important;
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
        }

        .features-single-item2 h3 {
            color: #004d9b !important;
        }

        /* CTA Section */
        .contact-us-area {
            background-color: #f5f7fa !important;
        }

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

        /* ===== RESPONSIVE ===== */
        @media (max-width: 991px) {
            .page-banner-content h2 {
                font-size: 2.2rem !important;
            }
            .features-content {
                margin-left: 0 !important;
                margin-top: 20px !important;
            }
        }

        @media (max-width: 767px) {
            .page-banner-content h2 {
                font-size: 1.8rem !important;
            }
            .services-single-item {
                padding: 24px 20px !important;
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
                        <a class="nav-link" href="about-us.php">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="services.php">Services</a>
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
                <li class="mobile-menu-list border-bottom"><a href="about-us.php" class="nav-link">About Us</a></li>
                <li class="mobile-menu-list active border-bottom"><a href="services.php">Services</a></li>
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
                <h2 class="text-white">Our Services</h2>
                <ul class="d-flex justify-content-center align-items-center list-unstyled gap-2 mb-0">
                    <li><a href="index.php" class="text-decoration-none text-white">Home</a></li>
                    <li><i class="ti ti-chevron-right text-white"></i></li>
                    <li class="active">Services</li>
                </ul>
            </div>
        </div>
        <img src="assets/images/shape5.png" class="position-absolute top-0 start-0 d-none d-xl-inline-block transform-unset" alt="shape">
        <img src="assets/images/shape6.png" class="position-absolute bottom-0 start-0 end-0 mx-auto d-none d-xl-inline-block shape6 transform-unset" alt="shape">
    </div>

    <!-- ===== SERVICES ===== -->
    <div class="services-area ptb-120">
        <div class="container mw-1690">
            <div class="text-center mb-5" data-cues="slideInUp" data-duration="900">
                <span class="top-title">What We Offer</span>
                <h2 class="main-title mx-auto">Banking Services Designed <span class="under-line">Around</span> You</h2>
                <p class="mx-auto" style="max-width: 650px; color: #5a6a7e;">From everyday banking to long-term financial planning, we provide comprehensive services to help you manage and grow your money.</p>
            </div>
            <div class="row justify-content-center g-4" data-cues="slideInUp" data-duration="900">

                <div class="col-xl-4 col-md-6">
                    <div class="services-single-item rounded-4 p-4 p-xl-5 h-100">
                        <div class="icon rounded-circle d-flex align-items-center justify-content-center mb-4" style="width: 70px !important; height: 70px !important;">
                            <i class="ti ti-wallet fs-32"></i>
                        </div>
                        <h3 class="mb-3">Current Accounts</h3>
                        <p class="mb-4">Everyday banking made simple. Enjoy fee-free transactions, instant notifications, contactless payments, and seamless online and mobile banking access.</p>
                        <a href="customer/register.php" class="read-more-btn text-decoration-none d-flex align-items-center gap-2 fw-semibold">
                            Open Account <i class="ti ti-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-xl-4 col-md-6">
                    <div class="services-single-item rounded-4 p-4 p-xl-5 h-100">
                        <div class="icon rounded-circle d-flex align-items-center justify-content-center mb-4" style="width: 70px !important; height: 70px !important;">
                            <i class="ti ti-piggy-bank fs-32"></i>
                        </div>
                        <h3 class="mb-3">Savings Accounts</h3>
                        <p class="mb-4">Grow your money with competitive interest rates. Choose from instant access savings, fixed-term deposits, or regular saver accounts tailored to your goals.</p>
                        <a href="customer/register.php" class="read-more-btn text-decoration-none d-flex align-items-center gap-2 fw-semibold">
                            Start Saving <i class="ti ti-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-xl-4 col-md-6">
                    <div class="services-single-item rounded-4 p-4 p-xl-5 h-100">
                        <div class="icon rounded-circle d-flex align-items-center justify-content-center mb-4" style="width: 70px !important; height: 70px !important;">
                            <i class="ti ti-home-dollar fs-32"></i>
                        </div>
                        <h3 class="mb-3">Mortgages</h3>
                        <p class="mb-4">Find the right mortgage for your dream home. We offer competitive rates for first-time buyers, home movers, and those looking to remortgage with flexible terms.</p>
                        <a href="customer/register.php" class="read-more-btn text-decoration-none d-flex align-items-center gap-2 fw-semibold">
                            Explore Mortgages <i class="ti ti-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-xl-4 col-md-6">
                    <div class="services-single-item rounded-4 p-4 p-xl-5 h-100">
                        <div class="icon rounded-circle d-flex align-items-center justify-content-center mb-4" style="width: 70px !important; height: 70px !important;">
                            <i class="ti ti-credit-card fs-32"></i>
                        </div>
                        <h3 class="mb-3">Personal Loans</h3>
                        <p class="mb-4">Borrow what you need with transparent rates and flexible repayment terms. Whether it's a car, home improvement, or consolidating debt — we've got you covered.</p>
                        <a href="customer/register.php" class="read-more-btn text-decoration-none d-flex align-items-center gap-2 fw-semibold">
                            Get a Quote <i class="ti ti-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-xl-4 col-md-6">
                    <div class="services-single-item rounded-4 p-4 p-xl-5 h-100">
                        <div class="icon rounded-circle d-flex align-items-center justify-content-center mb-4" style="width: 70px !important; height: 70px !important;">
                            <i class="ti ti-arrows-exchange fs-32"></i>
                        </div>
                        <h3 class="mb-3">International Transfers</h3>
                        <p class="mb-4">Send and receive money worldwide with competitive exchange rates and low fees. Fast, secure, and trackable international transfers from your account.</p>
                        <a href="customer/register.php" class="read-more-btn text-decoration-none d-flex align-items-center gap-2 fw-semibold">
                            Send Money <i class="ti ti-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-xl-4 col-md-6">
                    <div class="services-single-item rounded-4 p-4 p-xl-5 h-100">
                        <div class="icon rounded-circle d-flex align-items-center justify-content-center mb-4" style="width: 70px !important; height: 70px !important;">
                            <i class="ti ti-building-bank fs-32"></i>
                        </div>
                        <h3 class="mb-3">Business Banking</h3>
                        <p class="mb-4">Dedicated business accounts with invoicing tools, payroll management, business loans, and merchant services to help your company thrive and grow.</p>
                        <a href="customer/register.php" class="read-more-btn text-decoration-none d-flex align-items-center gap-2 fw-semibold">
                            Learn More <i class="ti ti-arrow-right"></i>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- ===== WHY CHOOSE US ===== -->
    <div class="features-area-two ptb-120">
        <div class="container mw-1690">
            <div class="row align-items-center g-4">
                <div class="col-lg-6">
                    <div class="about-img h-100 reveal">
                        <img src="assets/images/choose-us-img.jpg" class="h-100 object-fit-cover rounded-4" alt="features">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="features-content ms-lg-4" data-cues="slideInUp" data-duration="900">
                        <span class="top-title">Why Choose <?= htmlspecialchars($bank_name) ?></span>
                        <h2 class="main-title">We Provide The <span class="under-line">Tools</span> For Your Financial Success</h2>
                        <p style="color: #5a6a7e !important;">We combine trusted banking experience with modern digital convenience to deliver a service that is reliable, secure, and easy to use.</p>

                        <div class="row g-4 mt-2">
                            <div class="col-md-6">
                                <div class="features-single-item2 shadow-sm h-100">
                                    <h3>Secure Banking</h3>
                                    <p style="color: #5a6a7e !important;">Multi-layer encryption and fraud protection on every transaction you make.</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="features-single-item2 shadow-sm h-100">
                                    <h3>Instant Access</h3>
                                    <p style="color: #5a6a7e !important;">Manage your accounts 24/7 via our mobile app and online banking platform.</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="features-single-item2 shadow-sm h-100">
                                    <h3>No Hidden Fees</h3>
                                    <p style="color: #5a6a7e !important;">Clear, transparent pricing with no surprises. You always know what you're paying.</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="features-single-item2 shadow-sm h-100">
                                    <h3>Dedicated Support</h3>
                                    <p style="color: #5a6a7e !important;">Our friendly team is available around the clock to help with any questions.</p>
                                </div>
                            </div>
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
                    <span class="top-title">Get Started</span>
                    <h2 class="main-title mw-1055 mx-auto">One Account. <span class="under-line">Unlimited</span> Banking Possibilities.</h2>
                    <div class="d-flex gap-30 flex-wrap justify-content-center mt-4">
                        <a href="customer/register.php" class="default-btn shadow-none border-0 active" style="background-color: #ffffff !important; color: #004d9b !important;">Open Account</a>
                        <a href="customer/login.php" class="default-btn shadow-none border-0" style="background-color: transparent !important; border: 2px solid #ffffff !important; color: #ffffff !important;">Login</a>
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