<?php

    declare(strict_types=1);
    
    // Import necessary files and initialize variables
    use App\Models\Wallet;

    // Include the initialization file which sets up autoloading, database connection, and session management
    include_once __DIR__ . '/includes/init.php';

    // Initialize Necessary Models
    $walletModel = $app->container()->get(Wallet::class);

    // Get User Details
    $userDetails = $userModel->findById($userId);
    $bankDetails = $walletModel->getBankDetails($userId);

    // Load Banks
    $bankList = $bankManager->loadBanks($userDetails['country']);

    // Array to hold banks details in front end
    $bankArray = [];

    // Define link path
    $linkPath = $isDevelopment ? "http://localhost/projects/demos/jobspot/register?ref=$userId" : "";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title><?= env('APP_NAME') ?> | Profile</title>
    <!-- Head Section File -->
    <?php include_once __DIR__ . '/includes/head.php'; ?>
</head>
<body>
    <div id="wrapper">
        <!-- Include the components file which contains the header and sidebar -->
        <?php include_once __DIR__ . '/includes/components.php'; ?>

        <!-- main contents -->
        <main id="site__main" class="2xl:ml-[--w-side]  xl:ml-[--w-side-sm] p-2.5 h-[calc(100vh-var(--m-top))] mt-[--m-top]">
            <div class="max-w-3xl mx-auto">
                <div class="box relative rounded-lg shadow-md">
                    <div class="flex md:gap-8 gap-4 items-center md:p-8 p-6 md:pb-4">
                        <div class="relative md:w-20 md:h-20 w-12 h-12 shrink-0"> 
                            <label for="file" class="cursor-pointer">
                                <img src='<?= $profile ?>' class='object-cover w-full h-full rounded-full user-profile' alt='Profile'/>
                                <input type="file" class="file-select hidden" />
                            </label>
      
                            <label for="file" class="md:p-1 p-0.5 rounded-full bg-slate-600 md:border-4 border-white absolute -bottom-2 -right-2 cursor-pointer dark:border-slate-700 file-click">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="md:w-4 md:h-4 w-3 h-3 fill-white">
                                    <path d="M12 9a3.75 3.75 0 100 7.5A3.75 3.75 0 0012 9z" />
                                    <path fill-rule="evenodd" d="M9.344 3.071a49.52 49.52 0 015.312 0c.967.052 1.83.585 2.332 1.39l.821 1.317c.24.383.645.643 1.11.71.386.054.77.113 1.152.177 1.432.239 2.429 1.493 2.429 2.909V18a3 3 0 01-3 3h-15a3 3 0 01-3-3V9.574c0-1.416.997-2.67 2.429-2.909.382-.064.766-.123 1.151-.178a1.56 1.56 0 001.11-.71l.822-1.315a2.942 2.942 0 012.332-1.39zM6.75 12.75a5.25 5.25 0 1110.5 0 5.25 5.25 0 01-10.5 0zm12-1.5a.75.75 0 100-1.5.75.75 0 000 1.5z" clip-rule="evenodd" />
                                </svg>            
                            </label>
                        </div>
    
                        <div class="flex-1">
                            <h3 class="md:text-xl text-base font-semibold text-black dark:text-white">
                                <?= $fullName ?>
                            </h3>
                            <p class="text-sm text-blue-600 mt-1 font-normal">
                               <?= ucfirst($role) ?>
                            </p>
                        </div>
    
                        <button class="inline-flex items-center gap-1 py-1 pl-2.5 pr-3 rounded-full bg-slate-50 border-2 border-slate-100 dark:text-white dark:bg-slate-700" type="button" aria-haspopup="true" aria-expanded="false"> 
                            <ion-icon name="person" class="text-base duration-500 group-aria-expanded:rotate-180 md hydrated" role="img" aria-label="chevron down outline"></ion-icon> 
                           <span class="font-medium text-sm status-checker">Profile</span> 
                        </button>
                    </div>
    
                    <!-- nav tabs -->
                    <div class="relative border-b" tabindex="-1" uk-slider="finite: true">
                        <nav class="uk-slider-container overflow-hidden nav__underline px-6 p-0 border-transparent -mb-px">
                            <ul class="uk-slider-items w-[calc(100%+10px)] !overflow-hidden" uk-switcher="connect: #setting_tab ; animation: uk-animation-slide-right-medium, uk-animation-slide-left-medium"> 
                                <li class="w-auto pr-2.5"> <a href="#">About</a> </li>
                                 <li class="w-auto pr-2.5"> <a href="#">Earnings</a> </li> 
                                <li class="w-auto pr-2.5"> <a href="#">Security</a> </li>                         
                            </ul>
                        </nav>
                                
                        <a class="absolute -translate-y-1/2 top-1/2 left-0 flex items-center w-20 h-full p-2 py-1 justify-start bg-gradient-to-r from-white via-white dark:from-slate-800 dark:via-slate-800" href="#" uk-slider-item="previous"> <ion-icon name="chevron-back" class="text-2xl ml-1"></ion-icon> </a>
                        <a class="absolute right-0 -translate-y-1/2 top-1/2 flex items-center w-20 h-full p-2 py-1 justify-end bg-gradient-to-l from-white via-white dark:from-slate-800 dark:via-slate-800" href="#" uk-slider-item="next">  <ion-icon name="chevron-forward" class="text-2xl mr-1"></ion-icon> </a>
                    </div> 
    
                    <div id="setting_tab" class="uk-switcher md:py-12 md:px-20 p-6 overflow-hidden text-black text-sm"> 
                        <!-- tab user basic info -->
                        <div>
                            <div>
                                <div class="space-y-6">
                                    <div class="md:flex items-center gap-10">
                                        <label class="md:w-32 text-right">Fullname</label>
                                        <div class="flex-1 max-md:mt-4">
                                            <input type='text' value='<?= $fullName ?>' class='lg:w-1/2 w-full user-name' disabled>
                                        </div>
                                    </div>
                                    <div class="md:flex items-center gap-10">
                                        <label class="md:w-32 text-right">Email</label>
                                        <div class="flex-1 max-md:mt-4">
                                            <input type='email' value='<?= $email ?>' class='w-full user-email' disabled>
                                        </div>
                                    </div> 
                                    <div class="md:flex items-center gap-10">
                                        <label class="md:w-32 text-right">Contact</label>
                                        <div class="flex-1 max-md:mt-4">
                                            <input type='text' value='<?= $userDetails['contact'] ?>' class='w-full user-contact' disabled>
                                        </div>
                                    </div> 
                                    <div class="md:flex items-center gap-10">
                                        <label class="md:w-32 text-right">Country</label>
                                        <div class="flex-1 max-md:mt-4">
                                           <input type='text' value='<?= $userDetails['country'] ?>' class='w-full user-country' disabled>
                                        </div>
                                    </div> 
                                    <div class="md:flex items-start gap-10">
                                        <label class="md:w-32 text-right">Bio</label>
                                        <div class="flex-1 max-md:mt-4">
                                            <textarea class='w-full user-bio' data-type=""><?= $userDetails['bio'] ?></textarea>
                                        </div>
                                    </div> 
                                     <div class="md:flex items-center gap-10">
                                        <label class="md:w-32 text-right">Date</label>
                                        <div class="flex-1 max-md:mt-4">
                                            <input type='text' value='<?= $userDetails['created_at'] ?>' class='w-full' disabled>
                                        </div>
                                    </div> 
                                    <?php if (in_array($role, ['Leader', 'leader'])): ?>
                                       <div class="md:flex items-start gap-10">
                                            <label class="md:w-32 text-right">Referral Link</label>
                                            <div class="flex-1 max-md:mt-4 position-relative">
                                                <input type='text' value='<?= $linkPath ?>' class='w-full link-text' disabled>
                                                <button type="button" class="button lg:px-6 bg-secondery max-md:flex-1 btn-link copy-button">Copy Link</button>
                                            </div>
                                        </div> 
                                       
                                    <?php endif; ?>
                                </div>
                                <div class="flex items-center gap-4 mt-16 lg:pl-[10.5rem]">
                                    <button type="button" class="button lg:px-6 bg-secondery max-md:flex-1">Cancel</button>
                                    <button type="button" class="button lg:px-10 bg-primary text-white max-md:flex-1 btn-details">Save <span class="ripple-overlay"></span></button>
                                </div>
                            </div> 
                        </div>

                        <!---- tab earnings ----->
                         <div>
                            <div>
                                <div class="space-y-6 max-w-lg mx-auto">
                                    <div class="md:flex items-center gap-16 justify-between max-md:space-y-3">
                                        <label class="md:w-40 text-right"> Currency </label>
                                        <div class="flex-1 max-md:mt-4">
                                            <input type='text' value='<?= $bankDetails['currency_code'] ?? 'NGN' ?>' class='w-full user-currency' disabled>
                                        </div>
                                    </div>
                                    <div class="md:flex items-center gap-16 justify-between max-md:space-y-3">
                                        <label class="md:w-40 text-right"> Account Number </label>
                                        <div class="flex-1 max-md:mt-4">
                                            <input type='text' value='<?= $bankDetails['account_number'] ?? 0 ?>' class='w-full user-account' style='color: white;'>
                                        </div>
                                    </div>
                                    <div class="md:flex items-center gap-16 justify-between">
                                        <label class="md:w-40 text-right"> Bank Name </label>
                                        <div class="flex-1 max-md:mt-4">
                                            <select class="form-control user-bank col-12" name="bank">
                                                <option value="">Select bank</option>

                                                <?php if ($bankList['message'] === 'Banks fetched successfully'): ?>
                                                    <?php if (!empty($bankList['data'])): ?>
                                                        <?php foreach ($bankList['data'] as $bank): ?>
                                                            <?php
                                                                $bankName = $bank['name']; 
                                                                $bankCode = $bank['code']; 
                                                                // Add to UI array
                                                                $bankInfo = [
                                                                    'name' => $bankName,
                                                                    'code' => $bankCode
                                                                ];
                                                                //Update array
                                                                array_push($bankArray, $bankInfo);
                                                            ?>

                                                            <option value='<?= $bankName ?>'><?= $bankName ?></option>

                                                        <?php endforeach; ?>
                                                    
                                                    <?php else: ?>
                                                        <option value="">No banks available</option>

                                                    <?php endif; ?>

                                                <?php else: ?>
                                                    <option value="">Error loading banks</option>
                                                <?php endif; ?>

                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex items-center justify-center gap-4 mt-16">
                                    <button type="button" class="button lg:px-6 bg-secondery max-md:flex-1">Cancel</button>
                                    <button type="button" class="button lg:px-10 bg-primary text-white max-md:flex-1 btn-bank"> Save</button>
                                </div>
                            </div>
                        </div>
                        
                        <!-- tab password-->
                        <div>
                            <div>
                                <div class="space-y-6 max-w-lg mx-auto">
                                    <div class="md:flex items-center gap-16 justify-between max-md:space-y-3">
                                        <label class="md:w-40 text-right">Current password</label>
                                        <div class="flex-1 max-md:mt-4 position-relative password-section">
                                            <input type="password" placeholder="Enter current password" class="w-full form-password">
                                            <i class="fa fa-eye btn-auth-icon"></i>
                                        </div>
                                    </div>
                                    <div class="md:flex items-center gap-16 justify-between max-md:space-y-3">
                                        <label class="md:w-40 text-right">New password</label>
                                        <div class="flex-1 max-md:mt-4 position-relative new-password-section">
                                            <input type="password" placeholder="Enter new password" class="w-full form-password-new">
                                            <i class="fa fa-eye btn-auth-icon"></i>
                                        </div>
                                    </div>
                                    <hr class="border-gray-100 dark:border-gray-700">
                                </div>
                                <div class="flex items-center justify-center gap-4 mt-16">
                                    <button type="button" class="button lg:px-6 bg-secondery max-md:flex-1">Cancel</button>
                                    <button type="button" class="button lg:px-10 bg-primary text-white max-md:flex-1 btn-password">Save</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Notification Bell Icon -->
    <div class="btn btn-lg-square notification-bell"></div>
    
    <!-- Footer Section File -->
    <?php include_once __DIR__ . '/includes/footer.php'; ?>

    <?php
        // Convert PHP array to JSON
        $jsonData = json_encode($bankArray);
        // Echo JSON data
        echo '<script>';
        echo "const jsonData = $jsonData;";
        echo '</script>';
    ?>

    <!-- Custom JavaScript -->
    <script type="module" src="<?php echo $cacheManager->parse('assets/js/profile.js'); ?>"></script>

</body>
</html>