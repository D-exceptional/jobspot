<?php

    declare(strict_types=1);
    
    // Import Initializer File
    require_once __DIR__ . '/includes/init.php';
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <title><?= env('APP_NAME') ?> | Services</title>
        <!--- Include head section file -->
        <?php include_once 'includes/head.php'; ?>
    </head>
    <body>
        <!--- Include header section file -->
        <?php include_once 'includes/header.php'; ?>

        <!-- Header Start -->
        <div class="container-fluid bg-breadcrumb">
            <div class="container text-center py-5" style="max-width: 900px;">
                <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">Our Services</h4>
                <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item"><a href="#">Pages</a></li>
                    <li class="breadcrumb-item active text-primary">Service</li>
                </ol>    
            </div>
        </div>
        <!-- Header End -->

                <!-- Service Start -->
        <div class="container-fluid service py-5">
            <div class="container py-5">
                <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 1000px;">
                    <h4 class="text-primary">Our Services</h4>
                    <h1 class="display-4 mb-4">We Provide Professional Services</h1>
                    <p class="mb-0">
                        At <?= env('APP_NAME') ?>, we pride ourselves on delivering exceptional services tailored to meet your unique needs.
                        From professional consultations to customized solutions, we ensure the highest quality in every project.
                    </p>
                </div>
                <div class="row g-4 justify-content-start">
                    <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.2s">
                        <div class="service-item">
                            <div class="service-img">
                                <img src="assets/img/medical.png" class="img-fluid rounded-top w-100" alt="">
                                <div class="service-icon p-3">
                                    <i class="fa fa-hospital fa-2x"></i>
                                </div>
                            </div>
                            <div class="service-content p-4">
                                <div class="service-content-inner">
                                    <a href="#" class="d-inline-block h4 mb-4">Medical Consultations</a>
                                    <p class="mb-4">Doctors can make money through consultations and we believe that healthcare should be accessible to everyone, no matter where you are.</p>
                                    <!--<a class="btn btn-primary rounded-pill py-2 px-4" href="#">Read More</a>-->
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.4s">
                        <div class="service-item">
                            <div class="service-img">
                                <img src="assets/img/legal.png" class="img-fluid rounded-top w-100" alt="">
                                <div class="service-icon p-3">
                                    <i class="fa fa-balance-scale fa-2x"></i>
                                </div>
                            </div>
                            <div class="service-content p-4">
                                <div class="service-content-inner">
                                    <a href="#" class="d-inline-block h4 mb-4">Legal Consultations</a>
                                    <p class="mb-4"><?= env('APP_NAME') ?> brings you a platform where you can easily access professional legal advice and earn money through consultations.</p>
                                    <!--<a class="btn btn-primary rounded-pill py-2 px-4" href="#">Read More</a>-->
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.6s">
                        <div class="service-item">
                            <div class="service-img">
                                <img src="assets/img/therapy.png" class="img-fluid rounded-top w-100" alt="">
                                <div class="service-icon p-3">
                                    <i class="fa fa-heartbeat fa-2x"></i>
                                </div>
                            </div>
                            <div class="service-content p-4">
                                <div class="service-content-inner">
                                    <a href="#" class="d-inline-block h4 mb-4">Therapy Consultations</a>
                                    <p class="mb-4">Connect with certified therapists and get the support you need, provide support for those in need anywhere around the world.</p>
                                    <!--<a class="btn btn-primary rounded-pill py-2 px-4" href="#">Read More</a>-->
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.8s">
                        <div class="service-item">
                            <div class="service-img">
                                <img src="assets/img/ecommerce.png" class="img-fluid rounded-top w-100" alt="">
                                <div class="service-icon p-3">
                                    <i class="fa fa-shopping-cart fa-2x"></i>
                                </div>
                            </div>
                            <div class="service-content p-4">
                                <div class="service-content-inner">
                                    <a href="#" class="d-inline-block h4 mb-4">E-commerce Setup</a>
                                    <p class="mb-4"><?= env('APP_NAME') ?> provides a thriving marketplace where e-commerce businesses, big and small, can grow and succeed.</p>
                                    <!--<a class="btn btn-primary rounded-pill py-2 px-4" href="#">Read More</a>-->
                                </div>
                            </div>
                        </div>
                    </div>
                     <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.8s">
                        <div class="service-item">
                            <div class="service-img">
                                <img src="assets/img/freelancing.png" class="img-fluid rounded-top w-100" alt="">
                                <div class="service-icon p-3">
                                    <i class="fa fa-chart-line fa-2x"></i>
                                </div>
                            </div>
                            <div class="service-content p-4">
                                <div class="service-content-inner">
                                    <a href="#" class="d-inline-block h4 mb-4">Freelancing Jobs</a>
                                    <p class="mb-4">In the <?= env('APP_NAME') ?> community, freelancers have the opportunity to make money by offering their skills and services..</p>
                                    <!--<a class="btn btn-primary rounded-pill py-2 px-4" href="#">Read More</a>-->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Service End -->

        <!--- Include footer section file -->
       <?php include_once 'includes/footer.php'; ?>

    </body>
</html>