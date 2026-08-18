<?php

    declare(strict_types=1);
    
    // Import necessary files and initialize variables
    use App\Models\Wallet;

    // Include the initialization file which sets up autoloading, database connection, and session management
    include_once __DIR__ . '/includes/init.php';

    // Initialize Necessary Models
    $walletModel = $app->container()->get(Wallet::class);

    // Get the current day of the week
    $currentDay = date('l');

    // Define the designated pay day (e.g., Friday)
    $payDay = 'Friday';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title><?= env('APP_NAME') ?> | Earnings</title>
    <!-- Head Section File -->
    <?php include_once __DIR__ . '/includes/head.php'; ?>
    <!-- Customized Stylesheets -->
    <link rel="stylesheet" href="<?php echo $cacheManager->parse('../assets/css/dashboard/tables.css'); ?>">   
    <link rel="stylesheet" href="<?php echo $cacheManager->parse('../assets/css/modal.css'); ?>">
</head>
<body>
    <div id="wrapper">
        <!-- Include the components file which contains the header and sidebar -->
        <?php include_once __DIR__ . '/includes/components.php'; ?>

        <!-- main contents -->
        <main id="site__main" class="2xl:ml-[--w-side]  xl:ml-[--w-side-sm] p-2.5 h-[calc(100vh-var(--m-top))] mt-[--m-top]">
            <div class="flex max-lg:flex-col 2xl:gap-12 gap-10 2xl:max-w-[1220px] max-w-[1065px] mx-auto" id="js-oversized">
                <div class="flex-1">
                    <div class="page-heading">
                        <h1 class="page-title">My Earnings</h1>
                    </div>
    
                    <!-- recomended writters-->
                    <div class="bg-secondery p-6 rounded-md mt-8 shadow dark:bg-dark2 table-container">
                        <!--<div class="grid sm:grid-cols-1 gap-3 mt-4">-->
                            <table>
                                <thead>
                                    <tr>
                                        <th>SN</th>
                                        <th>Type</th>
                                        <th>Total</th>
                                        <th>Balance</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                    
                                    <!-- Dynamic Stats -->
                                    <?php
                                        if (strtolower($role) === 'leader') {
                                            $rank        = $userModel->getLeaderRank($userId);
                                            $walletStats = $walletModel->getLeaderWalletStats($userId, $rank);

                                            // Include stats file
                                            include_once __DIR__ . '/includes/leader-wallet-stats.php';

                                        } else {
                                            $walletStats = $walletModel->getUserWalletStats($userId);

                                            // Include stats file
                                            include_once __DIR__ . '/includes/user-wallet-stats.php';
                                        }
                                    ?>
                                    <!-- Dynamic Stats Ends -->

                                </tbody>
                            </table>
                        <!--</div>-->
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Payment Modal -->
    <div class='overlay d-none'>
        <div class="withdraw-modal">
            <div class="col-12 d-flex row align-items-center justify-content-center">
                <h1 class="modal-header mb-3">Withdraw Funds</h1>
            </div>
            <div class="col-7 d-flex row align-items-center justify-content-center mb-3">
                <div class='form-text'>
                    <label for="facebook" class="text-white">Available<br>Amount (₦)</label>
                </div>
                <div class="col-sm-10">
                    <input type="number" class="text-white available_amount col-9" id='availableAmount' name="available_amount" disabled>
                </div>
            </div>
            <div class="col-7 d-flex row align-items-center justify-content-center mb-5">
                <div class='form-text'>
                    <label for="facebook" class="text-white">Withdraw Amount (₦)</label>
                </div>
                <div class="col-sm-10">
                    <input type="number" class="form-control withdrawal_amount col-9" name="withdrawal_amount" placeholder="Amount to withdraw">
                </div>
            </div>
            <div class="col-2 d-flex row align-items-center justify-content-center mb-3">
                <button type='button' class='btn btn-success btn-withdraw col-8 btn-sm'>Place Withdrawal</button>
            </div>
            <div class="col-2 d-flex row align-items-center justify-content-center">
                <span class='info-span'></span>
            </div>
        </div>
        <div class='modal-close'><i class="fa fa-times" aria-hidden="true"></i></div>
    </div>
    <!-- Payment Modal End-->

    <!-- Footer Section File -->
    <?php include_once __DIR__ . '/includes/footer.php'; ?>

    <!-- Custom JavaScript -->
    <script type="module" src="<?php echo $cacheManager->parse('assets/js/earning.js'); ?>"></script>

</body>
</html>