<?php

    declare(strict_types=1);
    
    // Import Initializer File
    require_once __DIR__ . '/includes/init.php';

    // Get status and page ID from URL
    $status = isset($_GET['status']) ? (string)$_GET['status'] : "Active";
    $page   = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;

    // List All Blogs
    $allBlogs = $blogModel->findByStatus($status, $page);
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <title><?= env('APP_NAME') ?> | Blog</title>
        <!--- Include head section file -->
        <?php include_once 'includes/head.php'; ?>
    </head>
    <body>
        <!--- Include header section file -->
        <?php include_once 'includes/header.php'; ?>

        <!-- Header Start -->
        <div class="container-fluid bg-breadcrumb">
            <div class="container text-center py-5" style="max-width: 900px;">
                <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">Our Blog</h4>
                <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item"><a href="#">Pages</a></li>
                    <li class="breadcrumb-item active text-primary">Blog</li>
                </ol>    
            </div>
        </div>
        <!-- Header End -->

        <!-- Blog Start -->
        <div class="container-fluid blog bg-light py-5">
            <div class="container py-5">
                <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 900px;">
                    <h4 class="text-primary">Our Blog</h4>
                    <h1 class="display-4 mb-4">Follow Up With New Updates</h1>
                    <p class="mb-0"></p>
                </div>
                <div class="row g-4 align-items-center justify-content-start blog-list">
                    <?php if (!empty($allBlogs)): ?>
                        <!-- Display All Blogs -->
                        <?php foreach ($allBlogs as $blog): ?>

                            <div class="col-lg-6 col-xl-4 wow fadeInUp" data-wow-delay="0.2s">
                                <div class="blog-item">
                                    <div class="blog-img">
                                        <img src="<?= $blog['banner'] ?>" class="img-fluid rounded-top w-100 blog-main-height" alt="Blog Image">
                                        <div class="blog-categiry py-2 px-4">
                                            <span><?= $blog['category'] ?></span>
                                        </div>
                                    </div>
                                    <div class="blog-content p-4">
                                        <div class="blog-comment d-flex justify-content-between mb-3">
                                            <div class="small"><span class="fa fa-user text-primary"></span> Admin</div>
                                            <div class="small"><span class="fa fa-calendar text-primary"></span> <?= $timeManager->parse($blog['created_at']); ?></div>
                                            <div class="small"><span class="fa fa-comment-alt text-primary"></span> <?= $numberManager->format((int)$blog['read_count'] ?? 0); ?> Reads</div>
                                        </div>
                                        <a href="read?id=<?= $blog['blog_id'] ?>" class="h4 d-inline-block mb-3"><?= $blog['title'] ?></a>
                                        <br>
                                        <a href="read?id=<?= $blog['blog_id'] ?>" class="btn p-0">Read More  <i class="fa fa-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div>

                        <?php endforeach; ?>

                        <?php else: ?>
                            
                        <!-- No Blog Available -->
                        <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s">
                            <h4 class="text-primary">No Blog Available</h4>
                            <p class="mb-0"> 
                                We currently do not have any blogs available. Please check back later for updates and new content. We appreciate your interest and look forward to sharing our insights with you soon.
                            </p>
                        </div>
                            
                        </div>

                    <?php endif; ?>
                </div>
                <div class="col-12 text-center wow fadeInUp mt-5" data-wow-delay="0.2s">
                    <button type="button" class="btn btn-primary rounded-pill py-3 px-5 btn-load">Load More</button>
                </div>
            </div>
        </div>
        <!-- Blog End -->

        <!--- Include footer section file -->
        <?php include_once 'includes/footer.php'; ?>

        <!--- Custom scripts ----->
        <script src="<?php echo $cacheManager->parse('assets/js/blog-list.js'); ?>" type="module"></script>

    </body>
</html>