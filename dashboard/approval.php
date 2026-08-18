<?php 

  declare(strict_types=1);
  
  // Import Necessary Models
  use App\Models\Wallet;

  // Import Initializer File
  require_once __DIR__ . '/includes/init.php';

  // Initialize Necessary Models
  $walletModel = $app->container()->get(Wallet::class);

  // Get type and page ID from URL
  $channel = isset($_GET['channel']) && is_string($_GET['channel']) ? (string)$_GET['channel'] : null;
  $page    = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;

  // Payments List
  $paymentList = $walletModel->getPaymentsByChannel();

  // Pagination parameters
  $totalPages  = $paymentList['total_pages'];
  $currentPage = $paymentList['page'];
  $baseUrl     = "approval?channel={$channel}";
?> 

<!DOCTYPE html>
<html lang="en">
<head>
  <title><?= ucfirst($user['role']) ?> | Payments</title>
  <?php include 'includes/head.php'; ?>
</head>
<body class="hold-transition sidebar-mini">
<!-- Site wrapper -->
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
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1><b>Pending Payments (<?= $numberManager->format($paymentList['total']) ?>)</b></h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
              <li class="breadcrumb-item active">Payments</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content content-view">

      <!-- Default box -->
      <div class="card h-550">
        <div class="card-header">
          <h3 class="card-title">Pending Payments</h3>
          <div class="card-tools">
            <?php if (!empty($paymentList['payments'])): ?>
              <!-- Default button -->
              <button type="button" class="btn bg-primary color-white btn-sm btn-load">Load More</button>
            <?php endif; ?>
            <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
              <i class="fas fa-minus"></i>
            </button>
          </div>
        </div>
        <div class="card-body p-0 overlow-x-auto white-space-normal">
          <table class="table table-striped projects">
            <thead>
              <tr>
                <th>S/N</th>
                <th>Receipt</th>
                <th>Fullname</th>
                <th>Email</th>
                <th>Amount</th>
                <th>Date</th>
                <th>Reference</th>
                <th>Channel</th>
                <th>Status</th>
                <th>Action</th>
                </tr>
            </thead>
            <tbody>
              <?php if (!empty($paymentList['payments'])): ?>
                <!-- Display All Payments -->
                <?php foreach ($paymentList['payments'] as $payment): ?>

                    <?php
                        $receiptUrl    = $payment['receipt_name'];
                        $fileExtension = strtolower(pathinfo($receiptUrl, PATHINFO_EXTENSION));

                        // Show receipt based on file extension
                        $receiptPath = in_array($fileExtension, ['jpg', 'jpeg', 'png']) && strpos($receiptUrl, 'https') !== false
                            ? $receiptUrl
                            : '../../../assets/img/pdf-preview.jpg';
                    ?>

                  <tr class='content-row' data-id='<?= $payment['payment_id'] ?>'>
                    <td>#</td>
                    <td>
                        <img src='<?= $receiptPath ?>' class='img-fluid wb-50 hmg-100 border-radius-10'>
                    </td>
                    <td class='fullname'><?= $payment['fullname'] ?></td>
                    <td><?= $payment['email'] ?></td>
                    <td><?= $currencyManager->format((float)$payment['payment_amount'] ?? 0); ?></td>
                    <td><?= $payment['created_at'] ?></td>
                    <td class='reference'><?= $payment['payment_ref'] ?></td>
                    <td><?= $payment['payment_channel'] ?></td>
                    <td class='status'>
                      <button class='btn <?= ($payment['payment_status'] === 'Completed') ? 'btn-success' : 'btn-danger' ?> btn-sm'>
                        <?= $payment['payment_status'] ?>
                      </button> 
                    </td>
                    <td class='action'>
                        <button class='btn btn-info btn-sm'>
                            <?= $payment['payment_status'] === 'Pending' ? 'Approve' : 'View' ?>
                        </button>
                    </td>
                  </tr>

                <?php endforeach; ?>

              <?php else: ?>
                <!-- No Product Available -->
                <td colspan="10" class='text-center'>No payments available</td>

              <?php endif; ?>
            </tbody>
          </table>
        </div>
        <!-- /.card-body -->
      </div>
      <!-- /.card -->

    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <!-- Footer section -->
  <?php include 'includes/footer.php'; ?>

  <!-- Custom Scripts -->
  <script src="<?php echo $cacheManager->parse('js/approval.js'); ?>" type="module"></script>

</body>
</html>
