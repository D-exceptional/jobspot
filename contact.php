<?php

    declare(strict_types=1);
    
    // Import Initializer File
    require_once __DIR__ . '/includes/init.php';
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <title><?= env('APP_NAME') ?> | Contact</title>
        <!--- Include head section file -->
        <?php include_once 'includes/head.php'; ?>
    </head>
    <body>
        <!--- Include header section file -->
        <?php include_once 'includes/header.php'; ?>

        <!-- Header Start -->
        <div class="container-fluid bg-breadcrumb">
            <div class="container text-center py-5" style="max-width: 900px;">
                <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">Contact Us</h4>
                <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item"><a href="#">Pages</a></li>
                    <li class="breadcrumb-item active text-primary">Contact</li>
                </ol>    
            </div>
        </div>
        <!-- Header End -->

        <!-- Contact Start -->
        <div class="container-fluid contact bg-light py-5">
            <div class="container py-5">
                <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 900px;">
                    <h4 class="text-primary">Contact Us</h4>
                    <h1 class="display-4 mb-4">Get Across To Us</h1>
                </div>
                <div class="row g-5">
                    <div class="col-xl-6 wow fadeInLeft" data-wow-delay="0.2s">
                        <div class="contact-img d-flex justify-content-center" >
                            <div class="contact-img-inner">
                                <img src="assets/img/contact.png" class="img-fluid w-100 w-curve"  alt="Image">
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 wow fadeInRight" data-wow-delay="0.4s">
                        <div>
                            <h4 class="lh-base mb-4">Fill out this form to send a message.</h4>
                            <form>
                                <div class="row g-3">
                                    <div class="col-lg-12 col-xl-12">
                                        <div class="form-floating">
                                            <input type="text" class="form-control border-0 form-name form-text" data-type="name" id="name" placeholder="Your Name">
                                            <label for="name">Your Name</label>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-xl-12">
                                        <div class="form-floating">
                                            <input type="email" class="form-control border-0 form-email form-text" data-type="email" id="email" placeholder="Your Email">
                                            <label for="email">Your Email</label>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-xl-12">
                                        <div class="form-floating">
                                            <input type="phone" class="form-control border-0 form-phone form-text" data-type="phone" id="phone" placeholder="Phone">
                                            <label for="phone">Your Phone</label>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-xl-12">
                                        <select class="form-control border-0 form-select-input form-country" name="country">
                                            <option value="">Select Your Country</option>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-floating">
                                            <input type="text" class="form-control border-0 form-subject form-text" data-type="text" id="subject" placeholder="Subject">
                                            <label for="subject">Subject</label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-floating">
                                            <textarea class="form-control border-0 form-message form-text" data-type="text" placeholder="Leave a message here" id="message" style="height: 120px"></textarea>
                                            <label for="message">Message</label>
                                        </div>

                                    </div>
                                    <div class="col-12">
                                        <button class="btn btn-primary w-100 py-3 btn-contact" type="button">Send Message</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="col-12 row g-4 mt-5">
                        <div class="col-6 wow fadeInUp" data-wow-delay="0.2s">
                            <div class="row g-4">
                                <div class="col-md-6 col-lg-6 wow fadeInUp" data-wow-delay="0.2s">
                                    <div class="contact-add-item">
                                        <div class="contact-icon text-primary mb-4">
                                            <i class="fas fa-map-marker-alt fa-2x"></i>
                                        </div>
                                        <div>
                                            <h4>Address</h4>
                                            <p class="mb-0">Lagos Island, Lagos, Nigeria</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-6 wow fadeInUp" data-wow-delay="0.4s">
                                    <div class="contact-add-item">
                                        <div class="contact-icon text-primary mb-4">
                                            <i class="fas fa-envelope fa-2x"></i>
                                        </div>
                                        <div>
                                            <h4>Mail Us</h4>
                                            <p class="mb-0">support@<?= strtolower(SITE_NAME) ?>.com</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-6 wow fadeInUp" data-wow-delay="0.6s">
                                    <div class="contact-add-item">
                                        <div class="contact-icon text-primary mb-4">
                                            <i class="fa fa-phone-alt fa-2x"></i>
                                        </div>
                                        <div>
                                            <h4>Telephone</h4>
                                            <p class="mb-0">(+234) 902 692 8911</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-6 wow fadeInUp" data-wow-delay="0.8s">
                                    <div class="contact-add-item">
                                        <div class="contact-icon text-primary mb-4">
                                            <i class="fab fa-firefox-browser fa-2x"></i>
                                        </div>
                                        <div>
                                            <h4>Website</h4>
                                            <p class="mb-0">https://<?= strtolower(SITE_NAME) ?>.com</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 wow fadeInUp" data-wow-delay="0.2s">
                            <div class="rounded">
                                <iframe class="rounded w-100" 
                                    style="height: 400px;" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d32672871.50406597!2d-8.951156889854603!3d1.5344267001722196!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x10a06c0a948cf5d5%3A0x108270c99e90f0b3!2sAfrica!5e0!3m2!1sen!2sng!4v1768333546384!5m2!1sen!2sng" 
                                    frameborder="0" allowfullscreen="" aria-hidden="false" tabindex="0" loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade">
                                </iframe>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Contact End -->

        <!--- Include footer section file -->
       <?php include_once 'includes/footer.php'; ?>

       <!-- Add user defined scripts here -->
       <script src="<?php echo $cacheManager->parse('assets/js/contact.js'); ?>" type="module"></script>

    </body>
</html>