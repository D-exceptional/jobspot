<?php

    declare(strict_types=1);
    
    // Import Initializer File
    require_once __DIR__ . '/includes/init.php';
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <title><?= env('APP_NAME') ?> | About</title>
        <!--- Include head section file -->
        <?php include_once 'includes/head.php'; ?>
    </head>
    <body>
        <!--- Include header section file -->
        <?php include_once 'includes/header.php'; ?>

        <!-- Header Start -->
        <div class="container-fluid bg-breadcrumb">
            <div class="container text-center py-5" style="max-width: 900px;">
                <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">About Us</h4>
                <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item"><a href="#">Pages</a></li>
                    <li class="breadcrumb-item active text-primary">About</li>
                </ol>    
            </div>
        </div>
        <!-- Header End -->

        <!-- About Start -->
        <div class="container-fluid bg-light about py-5">
            <div class="container py-5">
                <div class="row g-5">
                    <div class="col-xl-6 wow fadeInLeft" data-wow-delay="0.2s">
                        <div class="about-item-content bg-white rounded p-5 h-100">
                            <h4 class="text-primary">About Us</h4>
                            <h1 class="display-4 mb-4">A Platform For Growth And Opportunities</h1>
                            <p>
                                <?= env('APP_NAME') ?> is a vibrant platform connecting you to expert consultations and growth tools. 
                                From health to career and personal development, we offer resources and opportunities to help you thrive. 
                                Learn, earn, and grow — all in one place.
                            </p>
                            </p>
                            <p class="text-dark"><i class="fa fa-check text-primary me-3"></i>We're a team of innovators using technology.</p>
                            <p class="text-dark"><i class="fa fa-check text-primary me-3"></i>We empower businesses through cutting-edge solutions.</p>
                            <p class="text-dark mb-4"><i class="fa fa-check text-primary me-3"></i>Experts in quality services, customer support and more.</p>
                        </div>
                    </div>
                    <div class="col-xl-6 wow fadeInRight" data-wow-delay="0.2s">
                        <div class="bg-white rounded p-5 h-100">
                            <div class="row g-4 justify-content-center">
                                <div class="col-12">
                                    <div class="rounded bg-light">
                                        <img src="assets/img/boardroom.png" class="img-fluid rounded w-100" alt="">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="counter-item bg-light rounded p-3 h-100">
                                        <div class="counter-counting">
                                            <span class="text-primary fs-2 fw-bold" data-toggle="counter-up">50</span>
                                            <span class="h1 fw-bold text-primary">+</span>
                                        </div>
                                        <h4 class="mb-0 text-dark">Professional Partners</h4>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="counter-item bg-light rounded p-3 h-100">
                                        <div class="counter-counting">
                                            <span class="text-primary fs-2 fw-bold" data-toggle="counter-up">5</span>
                                            <span class="h1 fw-bold text-primary">+</span>
                                        </div>
                                        <h4 class="mb-0 text-dark">Awards WON</h4>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="counter-item bg-light rounded p-3 h-100">
                                        <div class="counter-counting">
                                            <span class="text-primary fs-2 fw-bold" data-toggle="counter-up">56</span>
                                            <span class="h1 fw-bold text-primary">+</span>
                                        </div>
                                        <h4 class="mb-0 text-dark">Satisfied Clients</h4>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="counter-item bg-light rounded p-3 h-100">
                                        <div class="counter-counting">
                                            <span class="text-primary fs-2 fw-bold" data-toggle="counter-up">10</span>
                                            <span class="h1 fw-bold text-primary">+</span>
                                        </div>
                                        <h4 class="mb-0 text-dark">Team Members</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- About End -->

        <!-- Mission And Vision Start -->
        <div class="container-fluid bg-light about">
            <div class="container">
                <div class="row g-5 py-md-3">
                    <div class="col-xl-6 wow fadeInLeft" data-wow-delay="0.2s">
                        <div class="about-item-content bg-white rounded p-5">
                            <h4 class="text-primary">Mission Statement</h4>
                            <h1 class="display-4 mb-4">Our Mission Statement</h1>
                            <p>
                                Here are our operational mission statement:
                            </p>
                            </p>
                            <p class="text-dark">
                                <i class="fa fa-check text-primary me-3"></i> 
                                To create a digital ecosystem where users can earn and grow through innovation, automation and community opportunities, ensuring financial 
                                empowerment for all.
                            </p>
                            <p class="text-dark">
                                <i class="fa fa-check text-primary me-3"></i>
                                Empower Finanacial Growth; Provide users with multiple earning opportunities through e-commerce, freelancing and professional consultations.
                            </p>
                            <p class="text-dark mb-4">
                                <i class="fa fa-check text-primary me-3"></i>
                                Promote Digital Inclusion; Ensure everyone, regardless of background, can participate in a fair and accessible online economy.
                            </p>

                             <p class="text-dark mb-4">
                                <i class="fa fa-check text-primary me-3"></i>
                               Foster Commununity & Collaboration; Build a thriving network where users can interact, learn and grow together.
                            </p>
                             <p class="text-dark mb-4">
                                <i class="fa fa-check text-primary me-3"></i>
                                Ensure Transparency & Trust; Operate with integrity by offering clear reward systems and secure transactions.
                            </p>
                        </div>
                    </div>
                    <div class="col-xl-6 wow fadeInLeft mb-md-5" data-wow-delay="0.2s">
                        <div class="about-item-content bg-white rounded p-5 h-100">
                            <h4 class="text-primary">Vision Statement</h4>
                            <h1 class="display-4 mb-4">Our Vision Statement</h1>
                            <p>
                                Here are our operational vision statement:
                            </p>
                            </p>
                            <p class="text-dark">
                                <i class="fa fa-check text-primary me-3"></i>
                                To build a fully automated and rewarding platform that integrates e-commerce, freelancing, professional consultations 
                                and decentralized transactions, making online earning accessible, fair and sustainable for everyone.
                            </p>
                            <p class="text-dark">
                                <i class="fa fa-check text-primary me-3"></i>
                                Become the No. 1 Digital Hub; To become a platform where users can earn money consistently without scams or ponzi structures.
                            </p>
                            <p class="text-dark mb-4">
                                <i class="fa fa-check text-primary me-3"></i>
                                Integrate Decentralized Finance (DeFi), a secure wallet gateway and seamless Samase Coin transactions.
                            </p>>
                            <p class="text-dark mb-4">
                                <i class="fa fa-check text-primary me-3"></i>
                                Launch AI-powered features, automate customer support and financial management for smoother experience.
                            </p>
                            <p class="text-dark mb-4">
                                <i class="fa fa-check text-primary me-3"></i>
                                Support Freelancers & Entrepreneurs; Offer a dedicated space for professionals to market their skills and connect with clients
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Mission And Vision End -->

       <!--- Include footer section file -->
       <?php include_once 'includes/footer.php'; ?>

    </body>
</html>