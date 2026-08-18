<?php

    declare(strict_types=1);
    
    // Import Initializer File
    require_once __DIR__ . '/includes/init.php';
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <title><?= env('APP_NAME') ?> | Terms Of Service</title>
        <!--- Include head section file -->
        <?php include_once 'includes/head.php'; ?>
    </head>
    <body>
        <!--- Include header section file -->
        <?php include_once 'includes/header.php'; ?>

        <!-- Header Start -->
        <div class="container-fluid bg-breadcrumb">
            <div class="container text-center py-5" style="max-width: 900px;">
                <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">Terms Of Service</h4>
                <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item"><a href="#">Pages</a></li>
                    <li class="breadcrumb-item active text-primary">Terms Of Service</li>
                </ol>    
            </div>
        </div>
        <!-- Header End -->

        <!-- Contact Start -->
        <div class="container-fluid contact bg-light py-5">
            <div class="container py-5">
                <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px;">
                    <h4 class="text-primary">Explore our terms of service</h4>
                    <h1 class="display-4 mb-4">Get acquainted with how we professionally work with you.</h1>
                </div>
                <div class="row g-5">
                    <!--
                    <div class="col-xl-6 wow fadeInLeft" data-wow-delay="0.2s">
                        <div class="contact-img d-flex justify-content-center" >
                            <div class="contact-img-inner">
                                <img src="assets/img/faq.png" class="img-fluid w-100 w-curve"  alt="Image">
                            </div>
                        </div>
                    </div>
                    -->
                    <div class="col-xl-6 wow fadeInRight" data-wow-delay="0.4s">
                        <div>
                            <h1 class="text-dark">Our Terms Of Service</h1>
                            <div class="col-lg-12 wow fadeInLeft" data-wow-delay="0.2s">
                               <span class="text-dark">
                                    Welcome to <?= env('APP_NAME') ?>. By accessing or using our platform, you agree to comply with the following Terms of Service. 
                               </span>
                               <br>
                               <br>
                               <h3 class="text-dark">Membership and Access</h3>
                               <span class="text-dark">
                                    ● Access to <?= env('APP_NAME') ?> requires a paid registration fee of ₦10,000. 
                                    <br>
                                    <br>
                                    ● Membership grants access to platform features including consultations, e-commerce, tasks, freelancing, and workshops. 
                                    <br>
                                    <br>
                                    ● Customers can view products and book consultations without paying a fee.
                               </span>
                               <br>
                               <br>
                               <h3 class="text-dark">Using the Platform</h3>
                               <span class="text-dark">
                                    ● You agree to provide accurate information when creating accounts. 
                                    <br>
                                    <br>
                                    ● Professionals must set consultation fees and provide truthful service descriptions. 
                                    <br>
                                    <br>
                                    ● Business owners, freelancers, and workshop hosts must comply with applicable laws in 
                                    offering products, services, or trainings.
                               </span>
                               <br>
                               <br>
                               <h3 class="text-dark">Earnings</h3>
                               <span class="text-dark">
                                    ● Earnings are generated from platform activities such as consultations, product sales, tasks, freelance jobs, and workshops. 
                                    <br>
                                    <br>
                                    ● Earnings will be recorded once tasks or services are completed or purchased. 
                                    <br>
                                    <br>
                                    ● <?= env('APP_NAME') ?> is not responsible for delays caused by third-party payment processors.
                               </span>
                               <br>
                               <br>
                               <h3 class="text-dark">Content and Conduct</h3>
                               <span class="text-dark">
                                    ● Users must not post illegal, harmful, or offensive content. 
                                    <br>
                                    <br>
                                    ● All digital products, workshops, and tasks must comply with intellectual property rights. 
                                    <br>
                                    <br>
                                    ● <?= env('APP_NAME') ?> reserves the right to remove content or suspend accounts violating these 
                                    terms.
                               </span>
                               <br>
                               <br>
                               <h3 class="text-dark">Liability</h3>
                               <span class="text-dark">
                                    ● <?= env('APP_NAME') ?> provides a platform to connect users but is not responsible for disputes, service quality, 
                                    or results of consultations or freelance work. 
                                    <br>
                                    <br>
                                    ● Users engage at their own risk when selling, buying, or completing tasks. 

                               </span>
                               <br>
                               <br>
                               <h3 class="text-dark">Termination</h3>
                               <span class="text-dark">
                                    ● <?= env('APP_NAME') ?> may suspend or terminate accounts for violations or suspicious activity. 
                                    <br>
                                    <br>
                                    ● Users may close their account at any time, subject to completing pending transactions.
                               </span>
                               <br>
                               <br>
                               <h3 class="text-dark">Changes to Terms</h3>
                               <span class="text-dark">
                                    These terms may be updated periodically. Continued use of the platform indicates acceptance of updates. 
                               </span>
                               <br>
                               <br>
                               <h3 class="text-dark">Governing Law</h3>
                               <span class="text-dark">
                                    These terms are governed by the laws of Nigeria, and any disputes arising from or relating 
                                    to these terms will be resolved in accordance with Nigerian law. 
                               </span>
                               <br>
                               <br>
                               <h3 class="text-dark">Contact Us</h3>
                               <span class="text-dark">
                                    For questions regarding Terms of Service, email support@<?= env('APP_NAME') ?>.com
                               </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Contact End -->

        <!--- Include footer section file -->
       <?php include_once 'includes/footer.php'; ?>

    </body>
</html>