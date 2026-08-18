<?php

    declare(strict_types=1);
    
    // Import Initializer File
    require_once __DIR__ . '/includes/init.php';
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <title><?= env('APP_NAME') ?> | Login</title>
        <!--- Include head section file -->
        <?php include_once 'includes/head.php'; ?>
    </head>
    <body>
        <!--- Include header section file -->
        <?php include_once 'includes/header.php'; ?>

        <!-- Header Start -->
        <div class="container-fluid bg-breadcrumb">
            <div class="container text-center py-5" style="max-width: 900px;">
                <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">Login</h4>
                <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item"><a href="#">Pages</a></li>
                    <li class="breadcrumb-item active text-primary">Login</li>
                </ol>    
            </div>
        </div>
        <!-- Header End -->

        <!-- Contact Start -->
        <div class="container-fluid contact bg-light py-5">
            <div class="container py-5">
                <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px;">
                    <h4 class="text-primary">User Login</h4>
                    <h1 class="display-4 mb-4">Login To Your Account</h1>
                </div>
                <div class="row g-5">
                    <div class="col-xl-6 wow fadeInLeft" data-wow-delay="0.2s">
                        <div class="contact-img d-flex justify-content-center" >
                            <div class="contact-img-inner">
                                <img src="assets/img/login.png" class="img-fluid w-100 w-curve"  alt="Image">
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 wow fadeInRight" data-wow-delay="0.4s">
                        <div>
                            <h4 class="lh-base mb-4 guide-text">Login to your account with your credentials.</h4>
                            <form>
                                <div class="row g-3">
                                    <div class="col-lg-12 col-xl-12">
                                        <div class="form-floating">
                                            <input type="email" class="form-control border-0 form-email" data-type="email" id="email" placeholder="Email Address">
                                            <label for="email">Your Email</label>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-xl-12 password-section">
                                        <div class="form-floating">
                                            <input type="password" class="form-control border-0 form-password" data-type="all" id="password" placeholder="Your Password">
                                            <label for="password">Your Password</label>
                                            <i class="fas fa-eye btn-auth-icon"></i>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-xl-12 new-password-section d-none">
                                        <div class="form-floating">
                                            <input type="password" class="form-control border-0 form-password-new" data-type="all" id="repassword" placeholder="Retype Password">
                                            <label for="repassword">Retype Password</label>
                                            <i class="fas fa-eye btn-auth-icon"></i>
                                        </div>
                                    </div>
                                    <div class="col-12 otp-section d-none">
                                        <div class="form-floating">
                                            <input type="text" class="form-control border-0 form-otp" data-type="numeric" placeholder="Enter OTP">
                                            <label for="otp">Password Reset OTP</label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <button class="btn btn-primary w-100 py-3 btn-login" type="button">Login</button>
                                    </div>
                                    <div class="col-12">
                                        <p class="info-p">Forgot password?  Reset it <b class="reset text-primary">here</b></p>
                                        <p>Don't have an account? Sign up <a href="register" ><b class="text-primary">here</b></a></p>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Contact End -->

        <!--- Include footer section file -->
        <?php include_once 'includes/footer.php'; ?>

        <!-- Add user defined scripts here -->
        <script src="<?php echo $cacheManager->parse('assets/js/login.js'); ?>" type="module"></script>

    </body>
</html>