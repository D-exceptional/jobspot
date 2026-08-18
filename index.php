<?php

    declare(strict_types=1);
    
    // Import Initializer File
    require_once __DIR__ . '/includes/init.php';

    // Define number of blogs to show on home page
    define('DEFAULT_HOME_BLOGS', 3);

    // Get status and page ID from URL
    $status = isset($_GET['status']) ? (string)$_GET['status'] : "Active";
    $page   = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;

    // List Home Blogs
    $homeBlogs = $blogModel->findByStatus($status, $page, DEFAULT_HOME_BLOGS);
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <title><?= env('APP_NAME') ?> | Home</title>
        <!--- Include head section file -->
        <?php include_once 'includes/head.php'; ?>
    </head>
    <body>
        <!--- Include header section file -->
        <?php include_once 'includes/header.php'; ?>

        <!-- Carousel Start -->
        <div class="header-carousel owl-carousel">
            <div class="header-carousel-item bg-main">
                <div class="carousel-caption">
                    <div class="container">
                        <div class="row g-4 align-items-center">
                            <div class="col-lg-7 animated fadeInLeft">
                                <div class="text-sm-center text-md-start">
                                    <h4 class="text-white text-uppercase fw-bold mb-4">Welcome To <?= env('APP_NAME') ?></h4>
                                    <h1 class="display-1 text-white mb-4">A platform built just for you</h1>
                                    <p class="mb-5 fs-5">We excel in delivering quality services with utmost precision</p>
                                    <div class="d-flex justify-content-center justify-content-md-start flex-shrink-0 mb-4">
                                        <a class="btn btn-light rounded-pill py-3 px-4 px-md-5 me-2" href="#"><i class="fas fa-play-circle me-2"></i> Watch Video</a>
                                        <a class="btn btn-dark rounded-pill py-3 px-4 px-md-5 ms-2" href="about">Learn More</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-5 animated fadeInRight">
                                <div class="calrousel-img" style="object-fit: cover;">
                                    <img src="assets/img/debating.png" class="img-fluid w-100 w-curve" alt="carousel-image">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="header-carousel-item bg-main">
                <div class="carousel-caption">
                    <div class="container">
                        <div class="row gy-4 gy-lg-0 gx-0 gx-lg-5 align-items-center">
                            <div class="col-lg-5 animated fadeInLeft">
                                <div class="calrousel-img">
                                    <img src="assets/img/debating.png" class="img-fluid w-100 w-curve" alt="carousel-image">
                                </div>
                            </div>
                            <div class="col-lg-7 animated fadeInRight">
                                <div class="text-sm-center text-md-end">
                                    <h4 class="text-white text-uppercase fw-bold mb-4">Get Onboard</h4>
                                    <h1 class="display-1 text-white mb-4">A platform where earning is seamless</h1>
                                    <p class="mb-5 fs-5">Get started for a wholesome experience created just for you</p>
                                    <div class="d-flex justify-content-center justify-content-md-end flex-shrink-0 mb-4">
                                        <a class="btn btn-light rounded-pill py-3 px-4 px-md-5 me-2" href="#"><i class="fas fa-play-circle me-2"></i> Watch Video</a>
                                        <a class="btn btn-dark rounded-pill py-3 px-4 px-md-5 ms-2" href="about">Learn More</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Carousel End -->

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
                            <a class="btn btn-primary rounded-pill py-3 px-5" href="about">More Information</a>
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

        <!-- Blog Start -->
        <div class="container-fluid blog bg-light py-5">
            <div class="container py-5">
                <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 1000px;">
                    <h4 class="text-primary">Our Blog</h4>
                    <h1 class="display-4 mb-4">Follow Up With New Updates</h1>
                    <p class="mb-0">

                    </p>
                </div>
                <div class="row g-4 align-items-center justify-content-start">
                    <?php if (!empty($homeBlogs)): ?>
                        <!-- Display All Blogs -->
                        <?php foreach ($homeBlogs as $blog): ?>

                            <?php
                                $article = $blog['article'] ?? '';
                                $short = strlen($article) > 50 ? substr($article, 0, 200) . '...' : $article;
                            ?>

                            <div class="col-lg-6 col-xl-4 wow fadeInUp" data-wow-delay="0.2s">
                                <div class="blog-item">
                                    <div class="blog-img">
                                        <img src="<?= $blog['banner'] ?>" class="img-fluid rounded-top w-100 blog-main-height" alt="">
                                        <div class="blog-categiry py-2 px-4">
                                            <span><?= $blog['category'] ?></span>
                                        </div>
                                    </div>
                                    <div class="blog-content p-4">
                                        <div class="blog-comment d-flex justify-content-between mb-3">
                                            <div class="small"><span class="fa fa-user text-primary"></span> Admin</div>
                                            <div class="small"><span class="fa fa-calendar text-primary"></span> <?= $timeManager->parse($blog['created_at']); ?></div>
                                            <div class="small"><span class="fa fa-comment-alt text-primary"></span> <?= $numberManager->format((int)$blog['read_count'] ?? 0); ?>  Reads</div>
                                        </div>
                                        <a href="read?id=<?= $blog['blog_id'] ?>" class="h4 d-inline-block mb-3"><?= $blog['title'] ?></a>
                                        <p class="mb-3"><?= $short ?></p>
                                        <a href="read?id=<?= $blog['blog_id'] ?>" class="btn p-0">Read More  <i class="fa fa-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div>

                        <?php endforeach; ?>

                        <?php else: ?>
                        <!-- No Blog Available -->
                        <td colspan="9" class='text-center'>No blog available</td>

                    <?php endif; ?>
                </div>
            </div>
        </div>
        <!-- Blog End -->

        <!--- Include footer section file -->
       <?php include_once 'includes/footer.php'; ?>

    </body>
</html>