<!-- Total Revenue -->
<div class="col-lg-3 col-6 dashboard-item">
    <div class="small-box bg-info bg-transparent border-primary color-primary">
        <div class="inner d-flex">
            <div class="icon-div w-20 d-flex align-items-center justify-items-center content-top">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="info-div w-80 d-flex flex-direction-column align-items-end justify-content-end wrap p-info amount-view" data-amount="<?= $walletStats['completed_total_payment'] ?? 0 ?>">
                <h4 class="text-center"><?= $currencyManager->format((float)$walletStats['completed_total_payment'] ?? 0); ?></h4>
                <p>Total Revenue</p>
            </div>
        </div>
        <a href="#" class="small-box-footer bg-primary color-primary color-white"></a>
    </div>
</div>

<!-- Weekly Revenue -->
<div class="col-lg-3 col-6 dashboard-item">
    <div class="small-box bg-info bg-transparent border-primary color-primary">
        <div class="inner d-flex">
            <div class="icon-div w-20 d-flex align-items-center justify-items-center content-top">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="info-div w-80 d-flex flex-direction-column align-items-end justify-content-end wrap p-info amount-view" data-amount="<?= $walletStats['completed_weekly_payment'] ?? 0 ?>">
                <h4 class="text-center"><?= $currencyManager->format((float)$walletStats['completed_weekly_payment'] ?? 0); ?></h4>
                <p>Weekly Revenue</p>
            </div>
        </div>
        <a href="#" class="small-box-footer bg-primary color-primary color-white"></a>
    </div>
</div>

<!-- Pending Revenue -->
<div class="col-lg-3 col-6 dashboard-item">
    <div class="small-box bg-info bg-transparent border-primary color-primary">
        <div class="inner d-flex">
            <div class="icon-div w-20 d-flex align-items-center justify-items-center content-top">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="info-div w-80 d-flex flex-direction-column align-items-end justify-content-end wrap p-info amount-view" data-amount="<?= $walletStats['pending_weekly_payment'] ?? 0 ?>">
                <h4 class="text-center"><?= $currencyManager->format((float)$walletStats['pending_weekly_payment'] ?? 0); ?></h4>
                <p>Pending Revenue</p>
            </div>
        </div>
        <a href="#" class="small-box-footer bg-primary color-primary color-white"></a>
    </div>
</div>

<!-- Company Savings -->
<div class="col-lg-3 col-6 dashboard-item">
    <div class="small-box bg-info bg-transparent border-primary color-primary">
        <div class="inner d-flex">
            <div class="icon-div w-20 d-flex align-items-center justify-items-center content-top">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="info-div w-80 d-flex flex-direction-column align-items-end justify-content-end wrap p-info amount-view" data-amount="<?= $walletStats['company_savings_balance'] ?? 0 ?>">
                <h4 class="text-center"><?= $currencyManager->format((float)$walletStats['company_savings_balance'] ?? 0); ?></h4>
                <p>Company Savings</p>
            </div>
        </div>
        <a href="#" class="small-box-footer bg-primary color-primary color-white"></a>
    </div>
</div>

<!-- Wallet Balance -->
<div class="col-lg-3 col-6 dashboard-item">
    <div class="small-box bg-info bg-transparent border-primary color-primary">
        <div class="inner d-flex">
            <div class="icon-div w-20 d-flex align-items-center justify-items-center content-top">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="info-div w-80 d-flex flex-direction-column align-items-end justify-content-end wrap p-info amount-view" data-amount="<?= $walletStats['personal_current_balance'] ?? 0 ?>">
                <h4 class="text-center"><?= $currencyManager->format((float)$walletStats['personal_current_balance'] ?? 0); ?></h4>
                <p>Wallet Balance</p>
            </div>
        </div>
        <a href="#" class="small-box-footer bg-primary color-primary color-white"></a>
    </div>
</div>

<!-- Leaders Monthly Appreciation -->
<div class="col-lg-3 col-6 dashboard-item">
    <div class="small-box bg-info bg-transparent border-primary color-primary">
        <div class="inner d-flex">
            <div class="icon-div w-20 d-flex align-items-center justify-items-center content-top">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="info-div w-80 d-flex flex-direction-column align-items-end justify-content-end wrap p-info amount-view" data-amount="<?= $walletStats['monthly_appreciation_balance'] ?? 0 ?>">
                <h4 class="text-center"><?= $currencyManager->format((float)$walletStats['monthly_appreciation_balance'] ?? 0); ?></h4>
                <p>Monthly Appreciation</p>
            </div>
        </div>
        <a href="#" class="small-box-footer bg-primary color-primary color-white"></a>
    </div>
</div>

<!-- Leaders Blessing Bonus Balance -->
<div class="col-lg-3 col-6 dashboard-item">
    <div class="small-box bg-info bg-transparent border-primary color-primary">
        <div class="inner d-flex">
            <div class="icon-div w-20 d-flex align-items-center justify-items-center content-top">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="info-div w-80 d-flex flex-direction-column align-items-end justify-content-end wrap p-info amount-view" data-amount="<?= $walletStats['leader_blessing_bonus'] ?? 0 ?>">
                <h4 class="text-center"><?= $currencyManager->format((float)$walletStats['leader_blessing_bonus'] ?? 0); ?></h4>
                <p>Leader Blessing Bonus</p>
            </div>
        </div>
        <a href="#" class="small-box-footer bg-primary color-primary color-white"></a>
    </div>
</div>

<!-- Leaders Confidence Bonus Balance -->
<div class="col-lg-3 col-6 dashboard-item">
    <div class="small-box bg-info bg-transparent border-primary color-primary">
        <div class="inner d-flex">
            <div class="icon-div w-20 d-flex align-items-center justify-items-center content-top">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="info-div w-80 d-flex flex-direction-column align-items-end justify-content-end wrap p-info amount-view" data-amount="<?= $walletStats['leader_confidence_bonus'] ?? 0 ?>">
                <h4 class="text-center"><?= $currencyManager->format((float)$walletStats['leader_confidence_bonus'] ?? 0); ?></h4>
                <p>Leader Udofia Bonus</p>
            </div>
        </div>
        <a href="#" class="small-box-footer bg-primary color-primary color-white"></a>
    </div>
</div>

<!-- Pending Payout -->
<div class="col-lg-3 col-6 dashboard-item">
    <div class="small-box bg-info bg-transparent border-primary color-primary">
        <div class="inner d-flex">
            <div class="icon-div w-20 d-flex align-items-center justify-items-center content-top">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="info-div w-80 d-flex flex-direction-column align-items-end justify-content-end wrap p-info amount-view" data-amount="<?= $walletStats['pending_payout'] ?? 0 ?>">
                <h4 class="text-center"><?= $currencyManager->format((float)$walletStats['pending_payout'] ?? 0); ?></h4>
                <p>Pending Payout</p>
            </div>
        </div>
        <a href="#" class="small-box-footer bg-primary color-primary color-white"></a>
    </div>
</div>

<!-- Total Payout -->
<div class="col-lg-3 col-6 dashboard-item">
    <div class="small-box bg-info bg-transparent border-primary color-primary">
        <div class="inner d-flex">
            <div class="icon-div w-20 d-flex align-items-center justify-items-center content-top">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="info-div w-80 d-flex flex-direction-column align-items-end justify-content-end wrap p-info amount-view" data-amount="<?= $walletStats['total_payout'] ?? 0 ?>">
                <h4 class="text-center"><?= $currencyManager->format((float)$walletStats['total_payout'] ?? 0); ?></h4>
                <p>Total Payout</p>
            </div>
        </div>
        <a href="#" class="small-box-footer bg-primary color-primary color-white"></a>
    </div>
</div>

<!-- Active Blogs -->
<div class="col-lg-3 col-6 dashboard-item">
    <div class="small-box bg-info bg-transparent border-primary color-primary">
        <div class="inner d-flex">
            <div class="icon-div w-20 d-flex align-items-center justify-items-center content-top">
                <i class="fas fa-rss"></i>
            </div>
            <div class="info-div w-80 d-flex flex-direction-column align-items-end justify-content-end wrap p-info">
                <h4 class="text-center"><?= $numberManager->format($blogStats['active'] ?? 0); ?></h4>
                <p>Active Blogs</p>
            </div>
        </div>
        <a href="#" class="small-box-footer bg-primary color-primary color-white"></a>
    </div>
</div>

<!-- Pending Blogs -->
<div class="col-lg-3 col-6 dashboard-item">
    <div class="small-box bg-info bg-transparent border-primary color-primary">
        <div class="inner d-flex">
            <div class="icon-div w-20 d-flex align-items-center justify-items-center content-top">
                <i class="fas fa-rss"></i>
            </div>
            <div class="info-div w-80 d-flex flex-direction-column align-items-end justify-content-end wrap p-info">
                <h4 class="text-center"><?= $numberManager->format($blogStats['pending'] ?? 0); ?></h4>
                <p>Pending Blogs</p>
            </div>
        </div>
        <a href="#" class="small-box-footer bg-primary color-primary color-white"></a>
    </div>
</div>

<!-- Personal Blogs -->
<div class="col-lg-3 col-6 dashboard-item">
    <div class="small-box bg-info bg-transparent border-primary color-primary">
        <div class="inner d-flex">
            <div class="icon-div w-20 d-flex align-items-center justify-items-center content-top">
                <i class="fas fa-rss"></i>
            </div>
            <div class="info-div w-80 d-flex flex-direction-column align-items-end justify-content-end wrap p-info">
                <h4 class="text-center"><?= $numberManager->format($blogStats['personal'] ?? 0); ?></h4>
                <p>Personal Blogs</p>
            </div>
        </div>
        <a href="#" class="small-box-footer bg-primary color-primary color-white"></a>
    </div>
</div>

<!-- Active Tasks -->
<div class="col-lg-3 col-6 dashboard-item">
    <div class="small-box bg-info bg-transparent border-primary color-primary">
        <div class="inner d-flex">
            <div class="icon-div w-20 d-flex align-items-center justify-items-center content-top">
                <i class="fas fa-tasks"></i>
            </div>
            <div class="info-div w-80 d-flex flex-direction-column align-items-end justify-content-end wrap p-info">
                <h4 class="text-center"><?= $numberManager->format($taskStats['active'] ?? 0); ?></h4>
                <p>Active Tasks</p>
            </div>
        </div>
        <a href="#" class="small-box-footer bg-primary color-primary color-white"></a>
    </div>
</div>

<!-- Expired Tasks -->
<div class="col-lg-3 col-6 dashboard-item">
    <div class="small-box bg-info bg-transparent border-primary color-primary">
        <div class="inner d-flex">
            <div class="icon-div w-20 d-flex align-items-center justify-items-center content-top">
                <i class="fas fa-tasks"></i>
            </div>
            <div class="info-div w-80 d-flex flex-direction-column align-items-end justify-content-end wrap p-info">
                <h4 class="text-center"><?= $numberManager->format($taskStats['expired'] ?? 0); ?></h4>
                <p>Expired Tasks</p>
            </div>
        </div>
        <a href="#" class="small-box-footer bg-primary color-primary color-white"></a>
    </div>
</div>

<!-- Display Users By Role -->
<?php if (!empty($userStats)): ?>

    <?php foreach ($userStats as $key => $value): ?>

        <div class="col-lg-3 col-6 dashboard-item">
            <div class="small-box bg-transparent border-primary color-primary">
                <div class="inner d-flex">
                    <div class="icon-div w-20 d-flex align-items-center justify-items-center content-top">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="info-div w-80 d-flex flex-direction-column align-items-end justify-content-end wrap p-info">
                        <h4 class="text-center"><?= $numberManager->format($value ?? 0); ?></h4>
                        <p>Total <?= $key . 's' ?></p>
                    </div>
                </div>
                <a href="#" class="small-box-footer bg-primary color-primary color-white"></a>
            </div>
        </div>

    <?php endforeach; ?>

<?php endif; ?>

<!-- Total Inbox -->
<div class="col-lg-3 col-6 dashboard-item">
    <div class="small-box bg-info bg-transparent border-primary color-primary">
        <div class="inner d-flex">
            <div class="icon-div w-20 d-flex align-items-center justify-items-center content-top">
                <i class="fas fa-envelope"></i>
            </div>
            <div class="info-div w-80 d-flex flex-direction-column align-items-end justify-content-end wrap p-info">
                <h4 class="text-center"><?= $numberManager->format((float)$mailStats['inbox'] ?? 0); ?></h4>
                <p>Total Inbox</p>
            </div>
        </div>
        <a href="#" class="small-box-footer bg-primary color-primary color-white"></a>
    </div>
</div>

<!-- Total Outbox -->
<div class="col-lg-3 col-6 dashboard-item">
    <div class="small-box bg-info bg-transparent border-primary color-primary">
        <div class="inner d-flex">
            <div class="icon-div w-20 d-flex align-items-center justify-items-center content-top">
                <i class="fas fa-envelope"></i>
            </div>
            <div class="info-div w-80 d-flex flex-direction-column align-items-end justify-content-end wrap p-info">
                <h4 class="text-center"><?= $numberManager->format((float)$mailStats['outbox'] ?? 0); ?></h4>
                <p>Total Outbox</p>
            </div>
        </div>
        <a href="#" class="small-box-footer bg-primary color-primary color-white"></a>
    </div>
</div>

<!-- Total Notifications -->
<div class="col-lg-3 col-6 dashboard-item">
    <div class="small-box bg-info bg-transparent border-primary color-primary">
        <div class="inner d-flex">
            <div class="icon-div w-20 d-flex align-items-center justify-items-center content-top">
                <i class="fas fa-bell"></i>
            </div>
            <div class="info-div w-80 d-flex flex-direction-column align-items-end justify-content-end wrap p-info">
                <h4 class="text-center"><?= $numberManager->format((float)$notificationStats['all'] ?? 0); ?></h4>
                <p>Total Notifications</p>
            </div>
        </div>
        <a href="#" class="small-box-footer bg-primary color-primary color-white"></a>
    </div>
</div>

<!-- Total Notifications -->
<div class="col-lg-3 col-6 dashboard-item p-100">
    <div class="small-box bg-info bg-transparent border-primary color-primary">
        <div class="inner d-flex">
            <div class="icon-div w-20 d-flex align-items-center justify-items-center content-top">
                <i class="fas fa-bell"></i>
            </div>
            <div class="info-div w-80 d-flex flex-direction-column align-items-end justify-content-end wrap p-info">
                <h4 class="text-center"><?= $numberManager->format((float)$notificationStats['unread'] ?? 0); ?></h4>
                <p>Unread Notifications</p>
            </div>
        </div>
        <a href="#" class="small-box-footer bg-primary color-primary color-white"></a>
    </div>
</div>

