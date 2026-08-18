<?php

    declare(strict_types=1);
    
    // Include the initialization file which sets up autoloading, database connection, and session management
    include_once __DIR__ . '/includes/init.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title><?= env('APP_NAME') ?> | Help Center</title>
    <!-- Head Section File -->
    <?php include_once __DIR__ . '/includes/head.php'; ?>
    <!-- Customized Bootstrap Stylesheet -->
    <link rel="stylesheet" href="<?php echo $cacheManager->parse('../assets/css/dashboard/dashboard.css'); ?>"> 
</head>
<body>
    <div id="wrapper">
        <!-- Include the components file which contains the header and sidebar -->
        <?php include_once __DIR__ . '/includes/components.php'; ?>

        <!-- main contents -->
        <main id="site__main" class="2xl:ml-[--w-side]  xl:ml-[--w-side-sm] p-2.5 h-[calc(100vh-var(--m-top))] mt-[--m-top]">
            <div class="lg:flex 2xl:gap-12 gap-10 2xl:max-w-[1220px] max-w-[1065px] mx-auto" id="js-oversized">
                <div class="flex-1">
                    <div class="lg:max-w-[100vw] w-full">
                        <div class="page-heading">
                            <h1 class="page-title test"><?= env('APP_NAME') ?> Help Center</h1>
                            <nav class="nav__underline"></nav>
                        </div>
         
                        <!-- feature two slider -->
                        <div class="relative" tabindex="-1" uk-slider="auto play: false;finite: false">
                            <div class="uk-slider-container pb-1">
                                <ul class="uk-slider-items w-[calc(100%+14px)]" uk-scrollspy="target: > li; cls: uk-animation-scale-up; delay: 20;repeat:false" style="display: flex !important;flex-direction: row !important;flex-wrap: wrap !important;">
                                    <li class="pr-4 sm:w-1/2 w-full" uk-scrollspy-class="uk-animation-fade">
                                        <div class="card flex gap-1">
                                            <a href="#">
                                               <div class="card-media w-32 max-h-full h-full shrink-0">
                                                    <img src="../assets/img/logo.jpg" alt="Logo">
                                                </div> 
                                            </a> 
                                            <div class="card-body flex-1 py-4">
                                                <a href="#">
                                                    <h5 class="card-title">+2348076211985</h5>
                                                </a>
                                                <div class="text-xl flex items-center justify-between mt-2"> 
                                                    <h1 class="card-title">
                                                        <b>Call Us</b>
                                                    </h1>
                                                </div>
                                                <div class="flex gap-2">
                                                    <button type="button" class="button bg-secondery !w-auto" style="background: #3f3fd5;color: white;">Call</button>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="pr-4 sm:w-1/2 w-full" uk-scrollspy-class="uk-animation-fade">
                                        <div class="card flex gap-1">
                                            <a href="#">
                                               <div class="card-media w-32 max-h-full h-full shrink-0">
                                                    <img src="../assets/img/logo.jpg" alt="Logo">
                                                </div> 
                                            </a> 
                                            <div class="card-body flex-1 py-4">
                                                <a href="#">
                                                    <h5 class="card-title"><?= strtolower('support@' . env('APP_NAME') . '.com') ?></h5>
                                                </a>
                                                <div class="text-xl flex items-center justify-between mt-2"> 
                                                    <h1 class="card-title">
                                                        <b>Email Us</b>
                                                    </h1>
                                                </div>
                                                <div class="flex gap-2">
                                                    <button type="button" class="button bg-secondery !w-auto" style="background: #3f3fd5;color: white;">Mail</button>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="pr-4 sm:w-1/2 w-full" uk-scrollspy-class="uk-animation-fade">
                                        <div class="card flex gap-1">
                                            <a href="#">
                                               <div class="card-media w-32 max-h-full h-full shrink-0">
                                                    <img src="../assets/img/logo.jpg" alt="Logo">
                                                </div> 
                                            </a> 
                                            <div class="card-body flex-1 py-4">
                                                <a href="#">
                                                    <h5 class="card-title">Click the chat bubble</h5>
                                                </a>
                                                <div class="text-xl flex items-center justify-between mt-2"> 
                                                    <h1 class="card-title">
                                                        <b>Chat Us</b>
                                                    </h1>
                                                </div>
                                                <div class="flex gap-2">
                                                    <button type="button" class="button bg-secondery !w-auto" style="background: #3f3fd5;color: white;">Chat</button>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="pr-4 sm:w-1/2 w-full" uk-scrollspy-class="uk-animation-fade">
                                        <div class="card flex gap-1">
                                            <a href="#">
                                               <div class="card-media w-32 max-h-full h-full shrink-0">
                                                    <img src="../assets/img/logo.jpg" alt="Logo">
                                                </div> 
                                            </a> 
                                            <div class="card-body flex-1 py-4">
                                                <a href="#">
                                                    <h5 class="card-title"><?= env('APP_NAME') ?> Telegram</h5>
                                                </a>
                                                <div class="text-xl flex items-center justify-between mt-2"> 
                                                    <h1 class="card-title">
                                                        <b>Telegram Group</b>
                                                    </h1>
                                                </div>
                                                <div class="flex gap-2">
                                                    <button type="button" class="button bg-secondery !w-auto" style="background: #3f3fd5;color: white;">Join Now</button>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Footer Section File -->
    <?php include_once __DIR__ . '/includes/footer.php'; ?>

    <!-- Custom JavaScript -->
    <script type="module" src="<?php echo $cacheManager->parse('assets/js/support.js'); ?>"></script>
 
    <!--Start of Tawk.to Script--
    <script type="text/javascript">
        var Tawk_API = Tawk_API || {}, Tawk_LoadStart = new Date();
        (function () {
            var s1 = document.createElement("script"), s0 = document.getElementsByTagName("script")[0];
                s1.async = true;
                s1.src = 'https://embed.tawk.to/6753ba2f4304e3196aedeb39/1iefguj41';
                s1.charset = 'UTF-8';
                s1.setAttribute('crossorigin', '*');
                s0.parentNode.insertBefore(s1, s0);
        })();
    </script>
    <!--End of Tawk.to Script-->
    
    <!-- Google tag (gtag.js) --
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-TVSW4PWPDQ"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { 
            dataLayer.push(arguments); 
        }

        gtag('js', new Date());
        gtag('config', 'G-TVSW4PWPDQ');
    </script>

</body>
</html>