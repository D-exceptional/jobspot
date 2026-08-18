<?php

    declare(strict_types=1);
    
    // Import Initializer File
    require_once __DIR__ . '/includes/init.php';
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <title><?= env('APP_NAME') ?> | FAQ</title>
        <!--- Include head section file -->
        <?php include_once 'includes/head.php'; ?>
    </head>
    <body>
        <!--- Include header section file -->
        <?php include_once 'includes/header.php'; ?>

        <!-- Header Start -->
        <div class="container-fluid bg-breadcrumb">
            <div class="container text-center py-5" style="max-width: 900px;">
                <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">Frequently Asked Questions</h4>
                <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item"><a href="#">Pages</a></li>
                    <li class="breadcrumb-item active text-primary">FAQ</li>
                </ol>    
            </div>
        </div>
        <!-- Header End -->

        <!-- Contact Start -->
        <div class="container-fluid contact bg-light py-5">
            <div class="container py-5">
                <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px;">
                    <h4 class="text-primary">Explore Our Question Lobby</h4>
                    <h1 class="display-4 mb-4">Get Informed With Our FAQs</h1>
                </div>
                <div class="row g-5">
                    <div class="col-xl-6 wow fadeInLeft" data-wow-delay="0.2s">
                        <div class="contact-img d-flex justify-content-center" >
                            <div class="contact-img-inner">
                                <img src="assets/img/faq.png" class="img-fluid w-100 w-curve"  alt="Image">
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 wow fadeInRight" data-wow-delay="0.4s">
                        <div>
                            <h1 class="lh-base mb-4">Take a tour on our faqs.</h1>
                            <div class="col-lg-12 wow fadeInLeft" data-wow-delay="0.2s">
                                <div class="accordion accordion-flush bg-light rounded p-2" id="accordionFlushSection">
                                    <div class="accordion-item rounded-top col-lg-12">
                                        <h2 class="accordion-header" id="flush-headingOne">
                                            <button class="accordion-button collapsed rounded-top" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">
                                                What is <?= env('APP_NAME') ?> about? 
                                            </button>
                                        </h2>
                                        <div id="flush-collapseOne" class="accordion-collapse collapse" aria-labelledby="flush-headingOne"
                                            data-bs-parent="#accordionFlushSection">
                                            <div class="accordion-body">
                                                <?= env('APP_NAME') ?> is a dynamic all-in-one platform designed to connect users with expert consultations 
                                                across healthcare, therapy, legal services, and other professional fields. 
                                                Beyond consultations, the platform also offers integrated services such as e-commerce, tasks, freelancing, and 
                                                workshops, all as part of what <?= env('APP_NAME') ?> stands for. 
                                                <br>
                                                <br>
                                                From health and career growth to personal development and income opportunities, <?= env('APP_NAME') ?> 
                                                provides the tools and resources you need to learn, earn, and grow, all in one place. 
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="flush-headingTwo">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#flush-collapseTwo" aria-expanded="false" aria-controls="flush-collapseTwo">
                                            How can I join <?= env('APP_NAME') ?>?
                                            </button>
                                        </h2>
                                        <div id="flush-collapseTwo" class="accordion-collapse collapse" aria-labelledby="flush-headingTwo"
                                            data-bs-parent="#accordionFlushSection">
                                            <div class="accordion-body">
                                                Joining <?= env('APP_NAME') ?> is simple. Visit the registration page via <a href="register">this link</a>, sign up with your details, and create 
                                                your profile. 
                                                <br>
                                                <br>
                                                Once registered, you can explore the platform’s offerings by booking expert 
                                                consultations, accessing e-commerce services, completing tasks, freelancing, and joining 
                                                workshops designed to support your health, career, personal development, and income growth. 
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="flush-headingThree">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">
                                              Is <?= env('APP_NAME') ?> free to use? 
                                            </button>
                                        </h2>
                                        <div id="flush-collapseThree" class="accordion-collapse collapse" aria-labelledby="flush-headingThree"
                                            data-bs-parent="#accordionFlushSection">
                                            <div class="accordion-body">
                                                Access to the <?= env('APP_NAME') ?> platform requires a paid membership. Once you become a member, 
                                                you gain full access to the platform’s core offerings at no additional cost. 
                                                <br>
                                                These include booking consultations with professionals or creating a professional account to offer consultations, 
                                                accessing the e-commerce feature to sell products, completing tasks to earn income, applying 
                                                for job opportunities through the freelancing section, and participating in workshops where you 
                                                can sell digital products and host online training sessions. 
                                                <br>
                                                <br>
                                                Premium features may also be available for users who want enhanced access and additional 
                                                opportunities.
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="flush-headingFour">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#flush-collapseFour" aria-expanded="false" aria-controls="flush-collapseFour">
                                            How can I earn from the platform? 
                                            </button>
                                        </h2>
                                        <div id="flush-collapseFour" class="accordion-collapse collapse" aria-labelledby="flush-headingFour"
                                            data-bs-parent="#accordionFlushSection">
                                            <div class="accordion-body">
                                                You earn on the <?= env('APP_NAME') ?> platform by actively using its various income-generating features. 
                                                <br>
                                                Professionals can create a professional account, set their consultation fees, and earn from 
                                                bookings. 
                                                <br>
                                                Business owners can sell products or services through the e-commerce feature. 
                                                <br>
                                                Freelancers can access job openings, apply for roles, and earn from completed jobs. 
                                                <br>
                                                Creators and trainers can sell digital products or offer online trainings through the workshop feature.
                                                <br> 
                                                Users can also earn daily income by completing available tasks on the platform. 
                                                <br>
                                                <br>
                                                All these earning opportunities are available in one platform, giving you multiple ways to 
                                                generate income. 
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="flush-headingFive">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#flush-collapseFive" aria-expanded="false" aria-controls="flush-collapseFive">
                                             How do I create a professional account? 
                                            </button>
                                        </h2>
                                        <div id="flush-collapseFive" class="accordion-collapse collapse" aria-labelledby="flush-headingFive"
                                            data-bs-parent="#accordionFlushSection">
                                            <div class="accordion-body">
                                                To create a professional account on <?= env('APP_NAME') ?>, sign up via <a href="register">this link</a> and complete your 
                                                basic profile. From your dashboard, select the option to create a professional account, choose 
                                                your area of expertise, and provide the required details about your services. You can then set 
                                                your consultation rates, availability, and profile information. 
                                                <br>
                                                <br>
                                                Once approved, your professional account will be active and ready to receive consultation bookings.
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item rounded-bottom">
                                        <h2 class="accordion-header" id="flush-headingSix">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#flush-collapseSix" aria-expanded="false" aria-controls="flush-collapseSix">
                                             How do I start earning from the task feature?
                                            </button>
                                        </h2>
                                        <div id="flush-collapseSix" class="accordion-collapse collapse" aria-labelledby="flush-headingSix"
                                            data-bs-parent="#accordionFlushSection">
                                            <div class="accordion-body">
                                                You start earning from the Task feature by completing the available tasks listed on your task 
                                                dashboard. Each task comes with clear instructions and a specified expiry time, so it is 
                                                important to complete them before they expire. 
                                                <br>
                                                <br>
                                                Follow the guidelines provided for each task, and once a task is successfully completed, it will be marked as done 
                                                and your earnings  will be recorded in your earnings section.
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item rounded-bottom">
                                        <h2 class="accordion-header" id="flush-headingSeven">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#flush-collapseSeven" aria-expanded="false" aria-controls="flush-collapseSeven">
                                             What features are available and how can I earn from them? 
                                            </button>
                                        </h2>
                                        <div id="flush-collapseSeven" class="accordion-collapse collapse" aria-labelledby="flush-headingSeven"
                                            data-bs-parent="#accordionFlushSection">
                                            <div class="accordion-body">
                                                The <?= env('APP_NAME') ?> platform offers multiple features, each designed to provide earning opportunities: 
                                                <br>
                                                <br>
                                                • Consultations: Professionals can create a professional account, set their consultation fees, 
                                                and earn from client bookings across various fields such as healthcare, therapy, legal services, 
                                                and more. 
                                                <br>
                                                <br>
                                                • E-commerce: Users and business owners can list and sell products or services directly on the 
                                                platform and earn from each sale. 
                                                <br>
                                                <br>
                                                • Tasks: Users can complete available tasks on the task dashboard to earn daily income by 
                                                following the provided instructions before each task expires. 
                                                <br>
                                                <br>
                                                • Freelancing: Freelancers can access job openings, apply for roles that match their skills, and 
                                                earn from completed freelance jobs. 
                                                <br>
                                                <br>
                                                • Workshops: Creators and trainers can sell digital products, host online trainings, and earn from 
                                                workshop registrations and product sales. 
                                                <br>
                                                <br>
                                                All these features are integrated into one platform, giving users multiple ways to earn, grow, and 
                                                maximize opportunities on <?= env('APP_NAME') ?>. 
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item rounded-bottom">
                                        <h2 class="accordion-header" id="flush-headingEight">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#flush-collapseEight" aria-expanded="false" aria-controls="flush-collapseEight">
                                             Why is there a ₦10,000 registration fee?
                                            </button>
                                        </h2>
                                        <div id="flush-collapseEight" class="accordion-collapse collapse" aria-labelledby="flush-headingEight"
                                            data-bs-parent="#accordionFlushSection">
                                            <div class="accordion-body">
                                                The ₦10,000 registration fee gives you full access to multiple income-generating features all in 
                                                one platform. 
                                                <br>
                                                With this single payment, you can book or offer professional consultations, sell 
                                                products through e-commerce, earn from tasks, apply for freelance jobs, and sell digital 
                                                products or trainings via workshops. 
                                                <br>
                                                <br>
                                                Considering the range of opportunities and tools available 
                                                to help you learn, earn, and grow, the fee is a fair and valuable investment. 
                                            </div>
                                        </div>
                                    </div>

                                    <div class="accordion-item rounded-bottom">
                                        <h2 class="accordion-header" id="flush-headingNine">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#flush-collapseNine" aria-expanded="false" aria-controls="flush-collapseNine">
                                             Do customers pay to access the platform? 
                                            </button>
                                        </h2>
                                        <div id="flush-collapseNine" class="accordion-collapse collapse" aria-labelledby="flush-headingNine"
                                            data-bs-parent="#accordionFlushSection">
                                            <div class="accordion-body">
                                                No, customers do not pay to access the platform. They can use a direct link to view your 
                                                products or book consultations without any registration fee. 
                                                <br>
                                                <br>
                                                Customers are simply there to patronize your services or products, not to use the platform’s earning features or benefits. 
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item rounded-bottom">
                                        <h2 class="accordion-header" id="flush-headingTen">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#flush-collapseTen" aria-expanded="false" aria-controls="flush-collapseTen">
                                             When will I start earning on the platform? 
                                            </button>
                                        </h2>
                                        <div id="flush-collapseTen" class="accordion-collapse collapse" aria-labelledby="flush-headingTen"
                                            data-bs-parent="#accordionFlushSection">
                                            <div class="accordion-body">
                                                You can start earning on the <?= env('APP_NAME') ?> platform as soon as your account is set up and active. 
                                                <br>
                                                For professionals, earnings begin once clients book consultations. 
                                                <br>
                                                Business owners can start earning immediately after listing products on e-commerce. 
                                                <br>
                                                Freelancers earn once they apply for and complete jobs. 
                                                <br>
                                                Task completions and workshop sales generate income as soon as they are done or purchased. 
                                                <br>
                                                <br>
                                                Essentially, the sooner you engage with the platform’s features, the sooner you can start earning. 
                                            </div>
                                        </div>
                                    </div>
                                </div>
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