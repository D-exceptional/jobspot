<?php

    declare(strict_types=1);
    
    // Import necessary files and initialize variables
    use App\Models\Wallet;
    use App\Models\Mail;

    // Include the initialization file which sets up autoloading, database connection, and session management
    include_once __DIR__ . '/includes/init.php';

    // Initialize Necessary Models
    $walletModel = $app->container()->get(Wallet::class);
    $mailModel   = $app->container()->get(Mail::class);

    // Define dashboard images
    $dashboardImage = $role === 'leader' ? '../assets/img/leader-bg.png' : '../assets/img/icons-192.png';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title><?= env('APP_NAME') ?> | Dashboard</title>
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
                            <h1 class="page-title test">Dashboard</h1>
                            <nav class="nav__underline">
                                <ul class="group" uk-switcher="connect: #group-tabs ; animation: uk-animation-slide-right-medium, uk-animation-slide-left-medium"> 
                                    <li> 
                                        <a href="#">Earnings</a>
                                        <select class="commission-filter">
                                            <option value="">Today</option>
                                            <option value="">Last Week</option>
                                            <option value="">Last Month</option>
                                            <option value="">Last Year</option>
                                            <option value="">Custom Date</option>
                                        </select>
                                     </li>
                                     <li> 
                                        <a href="#"> Currency </a>
                                        <select class="currency-filter">
                                            <option value="NGN">NGN</option>
                                            <option value="GHS">GHS</option>
                                            <option value="KES">KES</option>
                                            <option value="CFA">CFA</option>
                                            <option value="ZAR">ZAR</option>
                                            <option value="USD">USD</option>
                                        </select>
                                     </li>
                                </ul> 
                            </nav>
                        </div>

                        <!-- Dynamic Stats -->
                        <?php
                            if ($role === 'leader') {
                                $rank = $userModel->getLeaderRank($userId);
                                $walletStats = $walletModel->getLeaderWalletStats($userId, $rank);

                                // Include stats file
                                include_once __DIR__ . '/includes/leader-dashboard-stats.php';
                            }

                            if ($role === 'user') {
                                $walletStats = $walletModel->getUserWalletStats($userId);

                               // Include stats file
                               include_once __DIR__ . '/includes/user-dashboard-stats.php';
                            }

                            if (!in_array($role, ['admin', 'user', 'leader', 'worker'])) {
                                $walletStats = $walletModel->getUserWalletStats($userId);

                                // Define service maps
                                $professionalServices = [
                                    ['intro' => 'Service', 'title' => 'E-Commerce', 'url' => 'https://shop.mrsamase.com'],
                                    ['intro' => 'Service', 'title' => 'Freelancing', 'url' => 'https://getjob.mrsamase.com'],
                                    ['intro' => 'Service', 'title' => 'Healthcare', 'url' => 'https://bookings.mrsamase.com'],
                                    ['intro' => 'Service', 'title' => 'Legal', 'url' => 'https://bookings.mrsamase.com'],
                                    ['intro' => 'Service', 'title' => 'Therapy', 'url' => 'https://bookings.mrsamase.com'],
                                ];

                                // Include stats file
                               include_once __DIR__ . '/includes/professional-dashboard-stats.php';
                            }
                        ?>
                        <!-- Dynamic Stats Ends -->

                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Footer Section File -->
    <?php include_once __DIR__ . '/includes/footer.php'; ?>

    <!-- Custom JavaScript -->
    <script type="module" src="<?php echo $cacheManager->parse('assets/js/dashboard.js'); ?>"></script>  

</body>
</html>