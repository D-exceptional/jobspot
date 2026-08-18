<?php 

  declare(strict_types=1);
  
  // Import Necessary Models
  use App\Models\Task;

  // Import Initializer File
  require_once __DIR__ . '/includes/init.php';

  // Initialize Necessary Models
  $taskModel = $app->container()->get(Task::class); 

  // Get status and page ID from URL
  $taskId = isset($_GET['taskId']) ? (int)$_GET['taskId'] : null;
  $page   = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;

  // Get Attempts
  $taskAttempts = $taskModel->getAttempt($taskId, $page);

  // Get pagination values
  $totalAttempts = $taskAttempts['total_pages'];
  $currentPage   = $taskAttempts['page'];
?> 

<!DOCTYPE html>
<html lang="en" style='overflow-x: hidden !important;width: 100vw;height: 100vh;'>
<head>
  <title><?= ucfirst($user['role']) ?> | Task | Attempts</title>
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
          <div class="col-sm-6 header-count">
            <h1><b>Task Attempts (<?= $numberManager->format($taskAttempts['total']) ?>)</b></h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href=".">Home</a></li>
              <li class="breadcrumb-item active">Task Attempts</li>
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
          <h3 class="card-title">All Attempts</h3>
          <div class="card-tools">
            <?php if (!empty($taskAttempts['attempts'])): ?>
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
                <th>Fullname</th>
                <th>Task Name</th>
                <th>Task Reward</th>
                <th>Attempt Link</th>
                <th>Attempt Date</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($taskAttempts['attempts'])): ?>
                <!-- Display All Task Attempts -->
                <?php foreach ($taskAttempts['attempts'] as $attempt): ?>

                  <tr class='content-row' data-uid='<?= $attempt['user_id'] ?>'>
                    <td>#</td>
                    <td><?= $attempt['fullname'] ?></td>
                    <td><?= $attempt['task_name'] ?></td>
                    <td><?= $currencyManager->format((int)$attempt['task_reward'] ?? 0); ?></td>
                    <td><?= $attempt['task_link'] ?></td>
                    <td><?= $attempt['created_at'] ?></td>
                    <td class='status'>
                      <button class='btn <?= ($attempt['task_status'] === 'Approved') ? 'btn-success' : 'btn-danger' ?> btn-sm'>
                        <?= $attempt['task_status'] ?>
                      </button> 
                    </td>
                    <td class='action'>
                      <div style="display: flex; gap: 10px;">
                        <?= ($attempt['task_status'] === 'Approved') 
                          ? "<button class='btn bg-primary color-white btn-sm btn-action w-150'>
                                <i class='fa fa-check'></i>
                                Approved
                            </button>
                            " 
                          : "<button class='btn bg-primary color-white btn-sm btn-action w-150'>Approve</button>"
                        ?>
                      </div>
                    </td>
                  </tr>

                <?php endforeach; ?>

                <?php else: ?>
                  <!-- No Blog Available -->
                  <td colspan="8" class='text-center'>No attempt available</td>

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
  <script src="<?php echo $cacheManager->parse('js/task-view.js'); ?>" type="module"></script>

</body>
</html>
