<!-- Pending Approvals -->
<div class="col-lg-3 col-6 dashboard-item">
    <div class="small-box bg-info bg-transparent border-primary color-primary">
        <div class="inner d-flex">
            <div class="icon-div w-20 d-flex align-items-center justify-items-center content-top">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="info-div w-80 d-flex flex-direction-column align-items-end justify-content-end wrap p-info amount-view">
                <h4 class="text-center"><?= $numberManager->compute(floor($walletStats['pending_weekly_payment'] / 10000) ?? 0); ?></h4>
                <p>Pending Payments</p>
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

