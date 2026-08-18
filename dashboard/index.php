<?php 

  declare(strict_types=1);
  
  // Import Necessary Models
  use App\Models\Wallet;
  use App\Models\Mail;
  use App\Models\Blog;
  use App\Models\Task;

  // Import Initializer File
  require_once __DIR__ . '/includes/init.php';

  // Initialize Necessary Models
  $walletModel = $app->container()->get(Wallet::class);
  $mailModel   = $app->container()->get(Mail::class);
  $blogModel   = $app->container()->get(Blog::class);
  $taskModel   = $app->container()->get(Task::class);

  // Get combined sales stats
  $walletStats  = $walletModel->getAdminWalletStats($userId);
  $mailStats    = $mailModel->getAdminMailStats($email, $fullname);
  $blogStats    = $blogModel->getBlogStats($userId);
  $taskStats    = $taskModel->getTaskStats();
  $userStats    = $userModel->countAllRoles();
  $notificationStats = $notificationModel->getNotificationStats($userId);
?>   

<!DOCTYPE html>
<html lang="en">
<head>
  <title><?= ucfirst($user['role']) ?> | Dashboard</title>
  <?php include 'includes/head.php'; ?>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
  <div class="wrapper">
    <!-- Navbar -->
    <?php include 'includes/header.php'; ?>
    <!-- /.navbar -->

    <!-- Main Sidebar Container -->
    <?php include 'includes/sidebar.php'; ?>
    <!-- / Main Sidebar Container -->

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
      <!-- Content Header (Page header) -->
      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-12">
              <h1 class="m-0"><b>Dashboard</b></h1>
            </div><!-- /.col -->
          </div><!-- /.row -->
          <div class="row mb-2 flex-wrap-nowrap">
            <div class="col-sm-6 d-flex align-items-center">
              <select class="border-none w-100 commission-filter">
                <option value="">Check Sales By:</option>
                <option value="today">Today</option>
                <option value="yesterday">Yesterday</option>
                <option value="last_week">Last Week</option>
                <option value="last_month">Last Month</option>
                <option value="last_year">Last Year</option>
                <option value="custom">Custom Date</option>
              </select>
            </div><!-- /.col -->
            <div class="col-sm-6 d-flex align-items-center" class='pr-2'>
              <select class="border-none w-50 currency-filter">
                <option value="">Select Currency</option>
                <option value="dollar">&#x24;</option>
                <option value="naira">&#x20A6;</option>
                <option value="cedis">&#x20B5;</option>
                <option value="shillings">&#83;</option>
                <option value="cefa">&#x20A3;</option>
                <option value="rand">&#82;</option>
              </select>
            </div><!-- /.col -->
          </div><!-- /.row -->
        </div><!-- /.container-fluid -->
      </div>
      <!-- /.content-header -->

      <!-- Main content -->
      <section class="content content-view">
        <div class="container-fluid">
          <!-- Small boxes (Stat box) -->
          <div class="row h-550">

            <!-- Include stats here -->
            <?php include 'includes/stats.php'; ?>

          </div>
        </div>
      </section>
      <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->
  </div>

  <!--- Commission Overlay ---->
  <div class="modal-card d-none">
    <div class="totals sales-section">Total sign-ups: <span></span></div>
    <div class="totals amount-section">Total revenue: <span></span></div>
    <p class="info">Search sales between date intervals</p>
    <div class="range-section">
      <p>From</p> 
      <input type="date" class="form-control date-from">
      <p>To</p> 
      <input type="date" class="form-control date-to">
      <div class="row align-items-center justify-content-center mt-15">
        <button class="form-control range-check">Search</button>
      </div>
    </div>
    <div class="close-modal">
      <i class='fa fa-times' aria-hidden='true'></i>
    </div>
  </div>

  <!-- Footer section -->
  <?php include 'includes/footer.php'; ?>

  <!-- Custom Scripts -->
  <script src="<?php echo $cacheManager->parse('./js/dashboard.js'); ?>" type="module"></script>

</body>
</html>
