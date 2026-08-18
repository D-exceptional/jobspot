<?php

    declare(strict_types=1);
    
    // Import Initializer File
    require_once __DIR__ . '/includes/init.php';

    // Get blog ID from URL
    $blogId = isset($_GET['id']) && is_numeric($_GET['id']) ? (int)$_GET['id'] : 1;

    // Get details
    $blogDetails = $blogModel->findOne($blogId);
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <title><?= env('APP_NAME') ?> | Blog | Read</title>
        <!--- Include head section file -->
        <?php include_once 'includes/head.php'; ?>
    </head>
    <body>
        <!--- Include header section file -->
        <?php include_once 'includes/header.php'; ?>

        <!-- Header Start -->
        <div class="container-fluid bg-breadcrumb">
            <div class="container text-center py-5" style="max-width: 900px;">
                <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">Read Blog</h4>
                <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item"><a href="#">Pages</a></li>
                    <li class="breadcrumb-item active text-primary">Read Blog</li>
                </ol>    
            </div>
        </div>
        <!-- Header End -->

        <!-- Contact Start -->
        <div class="container-fluid contact bg-light py-5">
            <div class="container py-5">
                <div class="text-start mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 1000px;">
                    <h4 class="text-primary">Now Reading:</h4>
                    <h1 class="display-4 mb-4 title"><?= $blogDetails['title'] ?></h1>
                </div>
                <div class="row g-5">
                    <div class="col-xl-6 wow fadeInLeft" data-wow-delay="0.2s">
                        <div class="contact-img d-flex justify-content-center" >
                            <div class="contact-img-inner">
                                <img src="<?= $blogDetails['banner'] ?>" class="img-fluid w-100 w-curve" style="height: 400px; object-fit: cover;" alt="Image">
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 wow fadeInRight" data-wow-delay="0.4s">
                        <div>
                            <div class="d-flex align-items-center justify-content-start">
                                <h4 class="mb-4">Article</h4>
                                <div class="blog-dot rounded-circle"></div>
                                <p>By Admin</p>
                                <div class="blog-dot rounded-circle"></div>
                                <p><?= $timeManager->parse($blogDetails['created_at']); ?></p>
                            </div>
                            <div class="article">
                               <?= $blogDetails['article'] ?>
                            </div>
                        </div>
                        <div class="col-12 d-flex align-item-center justify-content-center mt-4 p-3">
                            <div class="blog-icon btn-md-square rounded-circle">
                                <i class="fa fa-eye"></i> 
                                <div class="blog-stat-counter rounded-circle d-flex align-items-center justify-content-center text-white read-count">
                                    <?= $numberManager->format((int)$blogDetails['read_count'] ?? 0); ?>
                                </div>
                            </div>
                            <div class="blog-icon btn-md-square rounded-circle btn-like">
                                <i class="fa fa-heart"></i>
                                <div class="blog-stat-counter rounded-circle d-flex align-items-center justify-content-center text-white like-count">
                                    <?= $numberManager->format((int)$blogDetails['like_count'] ?? 0); ?>
                                </div>
                            </div>
                            <div class="blog-icon btn-md-square rounded-circle btn-share">
                                <i class="fa fa-share-alt"></i>
                                <div class="blog-stat-counter rounded-circle d-flex align-items-center justify-content-center text-white share-count">
                                    <?= $numberManager->format((int)$blogDetails['share_count'] ?? 0); ?>
                                </div>
                            </div>
                            <div class="blog-icon btn-md-square rounded-circle"><i class="fa fa-bookmark"></i></div>
                            <div class="blog-icon btn-md-square rounded-circle"><i class="fa fa-info-circle"></i></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Contact End -->

        <!--- Include footer section file -->
       <?php include_once 'includes/footer.php'; ?>

        <!--- Custom scripts ----->
        <script src="<?php echo $cacheManager->parse('assets/js/blog-read.js'); ?>" type="module"></script>

    </body>
</html>