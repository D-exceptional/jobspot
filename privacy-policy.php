<?php

    declare(strict_types=1);
    
    // Import Initializer File
    require_once __DIR__ . '/includes/init.php';
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <title><?= env('APP_NAME') ?> | Privacy Policy</title>
        <!--- Include head section file -->
        <?php include_once 'includes/head.php'; ?>
    </head>
    <body>
        <!--- Include header section file -->
        <?php include_once 'includes/header.php'; ?>

        <!-- Header Start -->
        <div class="container-fluid bg-breadcrumb">
            <div class="container text-center py-5" style="max-width: 900px;">
                <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">Privacy Policy</h4>
                <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item"><a href="#">Pages</a></li>
                    <li class="breadcrumb-item active text-primary">Privacy Policy</li>
                </ol>    
            </div>
        </div>
        <!-- Header End -->

        <!-- Contact Start -->
        <div class="container-fluid contact bg-light py-5">
            <div class="container py-5">
                <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px;">
                    <h4 class="text-primary">Explore our privacy policy</h4>
                    <h1 class="display-4 mb-4">Get acquainted with how we secure your data.</h1>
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
                            <h1 class="text-dark">Our Privacy Policy</h1>
                            <div class="col-lg-12 wow fadeInLeft" data-wow-delay="0.2s">
                               <span class="text-dark">
                                    We at <?= env('APP_NAME') ?> treat your privacy with the highest importance. Our Data Protection and 
                                    Privacy Policies outline the measures we take to collect, preserve, and safely protect your 
                                    personal information when you register on the platform, use our services, or engage with our 
                                    features such as consultations, e-commerce, tasks, freelancing, and workshops.
                                    <br> 
                                    <br> 
                                    These policies explain how we collect, use, and share information, as well as your rights 
                                    regarding your data. They have been reviewed and approved by our legal advisors to ensure 
                                    your information is handled securely and responsibly while providing you with the full benefits of 
                                    the platform.
                               </span>
                               <br>
                               <br>
                               <h3 class="text-dark">Information We Collect</h3>
                               <span class="text-dark">
                                    When you register and use <?= env('APP_NAME') ?>, we may collect the following information:
                                    <br>
                                    <br>
                                    ● Personal details (name, email, phone number, address) 
                                    <br>
                                    <br>
                                    ● Professional details (profession, consultation fees, expertise) 
                                    <br>
                                    <br>
                                    ● Payment information for membership or transactions 
                                    <br>
                                    <br>
                                    ● Activity on the platform, including task completions, purchases, and interactions with workshops or e-commerce 
                                    <br>
                                    <br>
                                    ● Technical data such as IP address, device type, and browser type
                               </span>
                               <br>
                               <br>
                               <h3 class="text-dark">How We Use Your Information</h3>
                               <span class="text-dark">
                                    We use your information to: 
                                    <br>
                                    <br>
                                    ● Provide and improve our services
                                    <br> 
                                    <br>
                                    ● Process payments and memberships 
                                    <br>
                                    <br>
                                    ● Enable communication between professionals and customers
                                    <br> 
                                    <br>
                                    ● Track task completion and calculate earnings 
                                    <br>
                                    <br>
                                    ● Send updates, promotions, and important notifications
                               </span>
                               <br>
                               <br>
                               <h3 class="text-dark">Sharing Your Information</h3>
                               <span class="text-dark">
                                    We do not sell your personal information. We may share information with: 
                                    <br>
                                    <br>
                                    ● Payment processors for transactions 
                                    <br>
                                    <br>
                                    ● Service providers assisting with platform operations 
                                    <br>
                                    <br>
                                    ● Other users as necessary for consultations, purchases, or task completion
                               </span>
                               <br>
                               <br>
                               <h3 class="text-dark">Data Security</h3>
                               <span class="text-dark">
                                    We implement reasonable security measures to protect your information. However, no system is 
                                    completely secure, and we cannot guarantee absolute security.
                               </span>
                               <br>
                               <br>
                               <h3 class="text-dark">Your Rights</h3>
                               <span class="text-dark">
                                    You can: 
                                    <br>
                                    <br>
                                    ● Access and update your personal information 
                                    <br>
                                    <br>
                                    ● Request deletion of your account 
                                    <br>
                                    <br>
                                    ● Opt-out of marketing communications 
                               </span>
                               <br>
                               <br>
                               <h3 class="text-dark">Cookies and Tracking </h3>
                               <span class="text-dark">
                                    We may use cookies to enhance your experience, track usage patterns, and personalize content. 
                               </span>
                               <br>
                               <br>
                               <h3 class="text-dark">Changes to This Policy </h3>
                               <span class="text-dark">
                                    We may update this policy periodically. All updates will be posted on the platform, and your continued use signifies acceptance. 
                               </span>
                               <br>
                               <br>
                               <h3 class="text-dark">Contact Us</h3>
                               <span class="text-dark">
                                    For questions about privacy, email us at support@<?= env('APP_NAME') ?>.com 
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