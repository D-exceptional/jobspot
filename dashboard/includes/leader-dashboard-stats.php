<!-- feature two slider -->
<div class="relative" tabindex="-1" uk-slider="auto play: false;finite: false">
    <div class="uk-slider-container pb-1">
        <ul class="uk-slider-items w-[calc(100%+14px)]" uk-scrollspy="target: > li; cls: uk-animation-scale-up; delay: 20;repeat:false" style="display: flex !important;flex-direction: row !important;flex-wrap: wrap !important;">
            <li class="pr-4 sm:w-1/2 w-full" uk-scrollspy-class="uk-animation-fade">
                <div class="card flex gap-1">
                    <a href="#">
                        <div class="card-media w-32 max-h-full h-full shrink-0">
                            <img src="<?= $dashboardImage ?>" alt="Logo">
                        </div> 
                    </a> 
                    <div class="card-body flex-1 py-4">
                        <a href="#">
                            <h5 class="card-title">Available Referral Earnings</h5>
                        </a>
                        <div class="text-xl flex items-center justify-between mt-2"> 
                            <h1 class="card-title amount-card" data-amount="<?= $walletStats['referral_balance'] ?? 0; ?>">
                                <?= $currencyManager->format((float)$walletStats['referral_balance'] ?? 0); ?>
                            </h1>
                        </div>
                        <div class="flex gap-2">
                            <button type="button" class="button bg-secondery !w-auto">Item</button>
                        </div>
                    </div>
                </div>
            </li>
            <li class="pr-4 sm:w-1/2 w-full" uk-scrollspy-class="uk-animation-fade">
                <div class="card flex gap-1">
                    <a href="#">
                        <div class="card-media w-32 max-h-full h-full shrink-0">
                            <img src="<?= $dashboardImage ?>" alt="Logo">
                        </div> 
                    </a> 
                    <div class="card-body flex-1 py-4">
                        <a href="#">
                            <h5 class="card-title">Total Referral Earnings</h5>
                        </a>
                        <div class="text-xl flex items-center justify-between mt-2"> 
                            <h1 class="card-title amount-card" data-amount="<?= $walletStats['referral_total'] ?? 0; ?>">
                               <?= $currencyManager->format((float)$walletStats['referral_total'] ?? 0); ?>
                            </h1>
                        </div>
                        <div class="flex gap-2">
                            <button type="button" class="button bg-secondery !w-auto">Item</button>
                        </div>
                    </div>
                </div>
            </li>
            <li class="pr-4 sm:w-1/2 w-full" uk-scrollspy-class="uk-animation-fade">
                <div class="card flex gap-1">
                    <a href="#">
                        <div class="card-media w-32 max-h-full h-full shrink-0">
                            <img src="<?= $dashboardImage ?>" alt="Logo">
                        </div> 
                    </a> 
                    <div class="card-body flex-1 py-4">
                        <a href="#">
                            <h5 class="card-title">Available Task Earnings</h5>
                        </a>
                        <div class="text-xl flex items-center justify-between mt-2"> 
                            <h1 class="card-title amount-card" data-amount="<?= $walletStats['task_balance'] ?? 0; ?>">
                                <?= $currencyManager->format((float)$walletStats['task_balance'] ?? 0); ?>
                            </h1>
                        </div>
                        <div class="flex gap-2">
                            <button type="button" class="button bg-secondery !w-auto">Item</button>
                        </div>
                    </div>
                </div>
            </li>
            <li class="pr-4 sm:w-1/2 w-full" uk-scrollspy-class="uk-animation-fade">
                <div class="card flex gap-1">
                    <a href="#">
                        <div class="card-media w-32 max-h-full h-full shrink-0">
                            <img src="<?= $dashboardImage ?>" alt="Logo">
                        </div> 
                    </a> 
                    <div class="card-body flex-1 py-4">
                        <a href="#">
                            <h5 class="card-title">Total Task Earnings</h5>
                        </a>
                        <div class="text-xl flex items-center justify-between mt-2"> 
                            <h1 class="card-title amount-card" data-amount="<?= $walletStats['task_total'] ?? 0; ?>">
                                <?= $currencyManager->format((float)$walletStats['task_total'] ?? 0); ?>
                            </h1>
                        </div>
                        <div class="flex gap-2">
                            <button type="button" class="button bg-secondery !w-auto">Item</button>
                        </div>
                    </div>
                </div>
            </li>
            <!------ TOP LEADER DATA SECTION ------>
            <?php if ($rank === 'Top'): ?>
                <li class='pr-4 sm:w-1/2 w-full' uk-scrollspy-class='uk-animation-fade'>
                    <div class='card flex gap-1'>
                        <a href='#'>
                            <div class='card-media w-32 max-h-full h-full shrink-0'>
                                <img src='<?= $dashboardImage ?>' alt='Logo'>
                            </div> 
                        </a> 
                        <div class='card-body flex-1 py-4'>
                            <a href='#'>
                                <h5 class='card-title'>Monthly Allowance</h5>
                            </a>
                            <div class='text-xl flex items-center justify-between mt-2'> 
                                <h1 class='card-title amount-card' data-amount="<?= $walletStats['monthly_balance'] ?? 0; ?>">
                                    <?= $currencyManager->format((float)$walletStats['monthly_balance'] ?? 0); ?>
                                </h1>
                            </div>
                            <div class='flex gap-2'>
                                <button type='button' class='button bg-secondery !w-auto'>Item</button>
                            </div>
                        </div>
                    </div>
                </li>
                <li class='pr-4 sm:w-1/2 w-full' uk-scrollspy-class='uk-animation-fade'>
                    <div class='card flex gap-1'>
                        <a href='#'>
                            <div class='card-media w-32 max-h-full h-full shrink-0'>
                                <img src='<?= $dashboardImage ?>' alt='Logo'>
                            </div> 
                        </a> 
                        <div class='card-body flex-1 py-4'>
                            <a href='#'>
                                <h5 class='card-title'>Bonus Allowance</h5>
                            </a>
                            <div class='text-xl flex items-center justify-between mt-2'> 
                                <h1 class='card-title amount-card' data-amount="<?= $walletStats['bonus_balance'] ?? 0; ?>">
                                    <?= $currencyManager->format((float)$walletStats['bonus_balance'] ?? 0); ?>
                                </h1>
                            </div>
                            <div class='flex gap-2'>
                                <button type='button' class='button bg-secondery !w-auto'>Item</button>
                            </div>
                        </div>
                    </div>
                </li>
            <?php endif; ?>
            <!------ TOP LEADER DATA SECTION ENDS ------>
            <li class="pr-4 sm:w-1/2 w-full" uk-scrollspy-class="uk-animation-fade">
                <div class="card flex gap-1">
                    <a href="#">
                        <div class="card-media w-32 max-h-full h-full shrink-0">
                            <img src="<?= $dashboardImage ?>" alt="Logo">
                        </div> 
                    </a> 
                    <div class="card-body flex-1 py-4">
                        <a href="#">
                            <h5 class="card-title">Pending Payout</h5>
                        </a>
                        <div class="text-xl flex items-center justify-between mt-2"> 
                            <h1 class='card-title amount-card' data-amount="<?= $walletStats['pending_payout'] ?? 0; ?>">
                                <?= $currencyManager->format((float)$walletStats['pending_payout'] ?? 0); ?>
                            </h1>
                        </div>
                        <div class="flex gap-2">
                            <button type="button" class="button bg-secondery !w-auto">View</button>
                        </div>
                    </div>
                </div>
            </li>
            <li class="pr-4 sm:w-1/2 w-full" uk-scrollspy-class="uk-animation-fade">
                <div class="card flex gap-1">
                    <a href="#">
                        <div class="card-media w-32 max-h-full h-full shrink-0">
                            <img src="<?= $dashboardImage ?>" alt="Logo">
                        </div> 
                    </a> 
                    <div class="card-body flex-1 py-4">
                        <a href="#">
                            <h5 class="card-title">Total Payout</h5>
                        </a>
                        <div class="text-xl flex items-center justify-between mt-2"> 
                            <h1 class='card-title amount-card' data-amount="<?= $walletStats['total_payout'] ?? 0; ?>">
                                <?= $currencyManager->format((float)$walletStats['total_payout'] ?? 0); ?>
                            </h1>
                        </div>
                        <div class="flex gap-2">
                            <button type="button" class="button bg-secondery !w-auto">View</button>
                        </div>
                    </div>
                </div>
            </li>
        </ul>
    </div>
</div>