<?php

    declare(strict_types=1);
    
    // Import necessary files and initialize variables
    use App\Models\Wallet;

    // Include the initialization file which sets up autoloading, database connection, and session management
    include_once __DIR__ . '/includes/init.php';

    // Initialize Necessary Models
    $walletModel = $app->container()->get(Wallet::class);

    // Get requested page from the URL, default to 1
    $page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;

    // Get withdrawals
    $withdrawalItems = $walletModel->getPaymentsByUser('Withdrawal', $userId, $page);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title><?= env('APP_NAME') ?> | Withdrawals</title>
    <!-- Head Section File -->
    <?php include_once __DIR__ . '/includes/head.php'; ?>
    <!-- Customized Stylesheets -->
    <link rel="stylesheet" href="<?php echo $cacheManager->parse('../assets/css/dashboard/tables.css'); ?>">  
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
                        <h1 class="page-title">Weekly Withdrawals</h1>
                        <nav class="nav__underline">
                            <ul uk-tab class="group" uk-switcher="connect: #ttabs ; animation: uk-animation-slide-right-medium, uk-animation-slide-left-medium"> 
                                <li class="pay-switch" data-type="all"><a href="#">All</a></li>
                                <li class="pay-switch" data-type="pending"><a href="#">Pending</a></li>
                                <li class="pay-switch" data-type="completed"><a href="#">Paid</a></li>
                                <li class="pay-switch load-more" data-type="load"><a href="#">Load More</a></li>
                            </ul> 
                        </nav>
                    </div>
    
                    <!-- recomended writters-->
                    <div class="bg-secondery p-6 rounded-md mt-8 shadow dark:bg-dark2 table-container">
                        <!--<div class="grid sm:grid-cols-1 gap-3 mt-4">-->
                            <table>
                                <thead>
                                   <tr>
                                        <th>SN</th>
                                        <th>Amount</th>
                                        <th>Account</th>
                                        <th>Bank</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Reference</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($withdrawalItems)): ?>
                                        <!------ Dispplay Withdrawals ------>
                                        <?php foreach ($withdrawalItems as $withdrawal): ?>

                                            <tr>
                                                <td>#</td>
                                                <td><?= $currencyManager->format((float)$withdrawal['amount'] ?? 0); ?></td>
                                                <td><?= $withdrawal['account'] ?></td>
                                                <td><?= $withdrawal['bank'] ?></td>
                                                <td><?= $withdrawal['created_at'] ?></td>
                                                <td class='status'>
                                                    <button type='button' class='btn <?= ($withdrawal['withdrawal_status'] === 'Completed') ? 'btn-success' : 'btn-error' ?> btn-sm'>
                                                        <?= $withdrawal['withdrawal_status'] ?>
                                                    </button>
                                                </td>
                                                <td><?= $withdrawal['reference'] ?></td>
                                                <td>
                                                    <button type='button' class='btn-info btn-sm' disabled>View</button>
                                                </td>
                                            </tr>

                                        <?php endforeach; ?>

                                    <?php else: ?>
                                        <!-- No Withdrawal Available -->
                                        <tr>
                                            <td colspan="9" class='text-center'>No withdrawals available</td>
                                        </tr>

                                    <?php endif; ?>

                                </tbody>
                            </table>
                        <!--</div>-->
                    </div>
                </div>
            </div>
        </main>
    </div>
    
    <!-- Footer Section File -->
    <?php include_once __DIR__ . '/includes/footer.php'; ?>

    <!-- Custom JavaScript -->
    <script type="module" src="<?php echo $cacheManager->parse('assets/js/withdrawal.js'); ?>"></script>

</body>
</html>