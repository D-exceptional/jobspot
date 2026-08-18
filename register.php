<?php

    declare(strict_types=1);
    
    // Import Initializer File
    require_once __DIR__ . '/includes/init.php';
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <title><?= env('APP_NAME') ?> | Register</title>
        <!--- Include head section file -->
        <?php include_once 'includes/head.php'; ?>
    </head>
    <body>
        <!--- Include header section file -->
        <?php include_once 'includes/header.php'; ?>

        <!-- Header Start -->
        <div class="container-fluid bg-breadcrumb">
            <div class="container text-center py-5" style="max-width: 900px;">
                <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">Register</h4>
                <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item"><a href="#">Pages</a></li>
                    <li class="breadcrumb-item active text-primary">Register</li>
                </ol>    
            </div>
        </div>
        <!-- Header End -->

        <!-- Form Start -->
        <div class="container-fluid contact bg-light py-5">
            <div class="container py-5">
                <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px;">
                    <h4 class="text-primary">Professional Onboarding</h4>
                    <h1 class="display-4 mb-4">Register For An Account</h1>
                </div>
                <div class="row g-5">
                    <div class="col-xl-6 wow fadeInLeft" data-wow-delay="0.2s">
                        <div class="contact-img d-flex justify-content-center" >
                            <div class="contact-img-inner">
                                <img src="assets/img/register.png" class="img-fluid w-100 w-curve"  alt="Image">
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 wow fadeInRight" data-wow-delay="0.4s">
                        <div>
                            <h4 class="lh-base mb-4">Fill out this form to create an account.</h4>
                            <form>
                                <fieldset>
                                    <legend>Personal Information</legend>
                                    <div class="row g-3">
                                        <div class="col-lg-12 col-xl-12">
                                            <div class="form-floating">
                                                <input type="text" class="form-control border-0 form-firstname form-text" data-type="name" placeholder="First Name" id="first-name">
                                                <label for="first-name">First Name</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-12 col-xl-12">
                                            <div class="form-floating">
                                                <input type="text" class="form-control border-0 form-lastname form-text" data-type="name" placeholder="Last Name" id="last-name">
                                                <label for="last-name">Last Name</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-12 col-xl-12">
                                            <div class="form-floating">
                                                <input type="email" class="form-control border-0 form-email form-text" data-type="email" placeholder="Email Address" id="email">
                                                <label for="email">Email Address</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-12 col-xl-12">
                                            <div class="form-floating">
                                                <input type="phone" class="form-control border-0 form-phone form-text" data-type="numeric" placeholder="Phone Number" id="phone">
                                                <label for="phone">Phone Number</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-12 col-xl-12">
                                            <select class="form-control border-0 form-select-input form-country" name="country">
                                                <option value="">Select Your Country</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-12 col-xl-12 state-section d-none">
                                            <select class="form-control border-0 form-select-input form-state" id="state">
                                                <option value="">Select Your State</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-12 col-xl-12 lga-section d-none">
                                            <select class="form-control border-0 form-select-input form-lga" id="lga">
                                                <option value="">Select Your LGA</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-12 col-xl-12 password-section">
                                            <div class="form-floating">
                                                <input type="password" class="form-control border-0 form-password form-text" data-type="all" placeholder="Your Password" id="password">
                                                <label for="password">Your Password</label>
                                                <i class="fas fa-eye btn-auth-icon"></i>
                                            </div>
                                        </div>
                                    </div>
                                </fieldset>
                                <fieldset>
                                    <legend>Membership Information</legend>
                                    <div class="row g-3">
                                        <div class="col-lg-12 col-xl-12">
                                            <select class="form-control border-0 form-select-input form-membership" name="membership">
                                                <option value="">Select Your Membership</option>
                                                <option value="Doctor">Doctor</option>
                                                <option value="Dermatologist">Dermatologist</option>
                                                <option value="Freelancer">Freelancer</option>
                                                <option value="Lawyer">Lawyer</option>
                                                <option value="Therapist">Therapist</option>
                                                <option value="Vendor">Vendor</option>
                                            </select>
                                        </div>
                                    </div>
                                </fieldset>
                                <div class="row g-3">
                                    <div class="col-12">
                                        <button class="btn btn-primary w-100 py-3 btn-signup" type="button">Register</button>
                                    </div>
                                    <div class="col-12 mt-5">
                                        <p>Already have an account? Login <a href="login"><b class="reset text-primary">here</b></a></p>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Form End -->

        <!-- Payment Modal -->
        <div class='overlay d-none'>
            <div class="payment-modal py-2 w-curve">
                <div class="bg-white rounded p-5">
                    <div class="g-3 justify-content-center">
                        <div class="col-12">
                            <div class="rounded bg-light mt-sm-3">
                                <img src="assets/img/boardroom.png" class="modal-bank img-fluid rounded w-100 w-curve" alt="">
                            </div>
                        </div>
                        <div class="col-12">
                            <h1 class="mb-3 modal-header">Make Payment</h1>
                            <p class="modal-info color-dark"></p>
                        </div>
                        <div class="col-12 mb-2 file-section d-none">
                            <input type="file" class="form-control form-file" id="receipt" placeholder="Attach Payment Receipt">
                            <label for="receipt">Attach Payment Receipt</label>
                        </div>
                        <div class="col-12">
                            <button class="btn btn-primary bg-dark w-100 py-3 mb-3 btn-receipt" type="button">I have paid</button>
                            <button class="btn btn-primary bg-dark w-100 py-3 mt-sm-4 d-none btn-submit" type="button">Submit</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class='modal-close'><i class="fa fa-times"></i></div>
        </div>
        <!-- Payment Modal End-->

        <!--- Include footer section file -->
        <?php include_once 'includes/footer.php'; ?>

        <!-- Flutterwave Payments -->
        <script src="https://checkout.flutterwave.com/v3.js"></script>
    
        <!-- Core Javascript -->

        <!--- SWITCH TO THIS CODE FOR MANUAL PAYMENTS ----->
        <!--<script src="assets/js/register-manual.js" type="module"></script>-->

        <!--- SWITCH TO THIS CODE FOR FLUTTERWAVE PAYMENTS ----->
        <script src="<?php echo $cacheManager->parse('assets/js/register-auto.js'); ?>" type="module"></script>

    </body>
</html>