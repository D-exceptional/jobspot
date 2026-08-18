<?php

    declare(strict_types=1);

    // Import Initializer File
    require_once __DIR__ . '/includes/init.php';
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <title><?= env('APP_NAME') ?> | Switch Role</title>
        <!--- Include head section file -->
        <?php include_once 'includes/head.php'; ?>
    </head>
    <body>
        <!--- Include header section file -->
        <?php include_once 'includes/header.php'; ?>

        <!-- Header Start -->
        <div class="container-fluid bg-breadcrumb">
            <div class="container text-center py-5" style="max-width: 900px;">
                <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">Switch Role</h4>
                <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item"><a href="#">Pages</a></li>
                    <li class="breadcrumb-item active text-primary">Switch</li>
                </ol>    
            </div>
        </div>
        <!-- Header End -->

        <!-- Contact Start -->
        <div class="container-fluid contact bg-light py-5">
            <div class="container py-5">
                <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px;">
                    <h4 class="text-primary">Switch Role</h4>
                    <h1 class="display-4 mb-4">Switch User Role</h1>
                </div>
                <div class="row g-5">
                    <div class="col-xl-6 wow fadeInLeft" data-wow-delay="0.2s">
                        <div class="contact-img d-flex justify-content-center" >
                            <div class="contact-img-inner">
                                <img src="assets/img/boardroom.png" class="img-fluid w-100 w-curve"  alt="Image">
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 wow fadeInRight" data-wow-delay="0.4s">
                        <div>
                            <h4 class="lh-base mb-4 guide-text">Select Any Role From The Dropdown Menu.</h4>
                            <form>
                                <div class="row g-3">
                                    <div class="col-lg-12 col-xl-12">
                                        <div class="form-floating">
                                            <input type="email" class="form-control border-0 form-email text-muted" data-type="email" id="email" value="chukwuebukaokeke09@gmail.com" disabled>
                                            <label for="email">Your Email</label>
                                        </div>
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-lg-12 col-xl-12">
                                            <select class="form-control border-0 form-select-input form-membership" name="membership">
                                                <option value="">Select Membership</option>
                                                <option value="Admin">Admin</option>
                                                <option value="User">User</option>
                                                <option value="Worker">Worker</option>
                                                <option value="Leader">Leader</option>
                                                <option value="Doctor">Doctor</option>
                                                <option value="Dermatologist">Dermatologist</option>
                                                <option value="Freelancer">Freelancer</option>
                                                <option value="Lawyer">Lawyer</option>
                                                <option value="Therapist">Therapist</option>
                                                <option value="Vendor">Vendor</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <button class="btn btn-primary w-100 py-3 btn-switch" type="button">Change Membership</button>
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
        <script src="<?php echo $cacheManager->parse('assets/js/switch.js'); ?>" type="module"></script>

    </body>
</html>