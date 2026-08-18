<?php 

  declare(strict_types=1);

  // Import Necessary Models
  use App\Models\Task;

  // Import Initializer File
  require_once __DIR__ . '/includes/init.php';

  // Initialize Necessary Models
  $taskModel = $app->container()->get(Task::class); 

  // Get status and page ID from URL
  $status = isset($_GET['status']) ? (string)$_GET['status'] : "Active";
  $page   = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;

  // Get current date
  $currentDate = date('Y-m-d H:i:s');

  // List Tasks
  $taskList = $taskModel->findByStatus($status, $page);
?> 

<!DOCTYPE html>
<html lang="en" style='overflow-x: hidden !important;width: 100vw;height: 100vh;'>
<head>
  <title><?= ucfirst($user['role']) ?> | Tasks</title>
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
            <h1><b><?= $status ?> Tasks</b></h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href=".">Home</a></li>
              <li class="breadcrumb-item active"><?= $status ?> Tasks</li>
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
          <h3 class="card-title"><?= $status ?> Tasks</h3>
          <div class="card-tools">
            <?php if (!empty($taskList)): ?>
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
                <th>Title</th>
                <th>Reward</th>
                <th>Start</th>
                <th>End</th>
                <th>Status</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($taskList)): ?>
                <!-- Display All Tasks -->
                <?php foreach ($taskList as $task): ?>

                  <?php
                    $statusText  = $task['end_date'] > $currentDate ? 'Active' : 'Expired';
                    $statusClass = $statusText === 'Active' ? 'btn-success' : 'btn-danger';
                  ?>

                  <tr class='content-row' data-id='<?= $task['task_id'] ?>'>
                    <td>#</td>
                    <td class='title'><?= $task['task_name'] ?></td>
                    <td><?= $currencyManager->format((int)$task['task_reward'] ?? 0); ?></td>
                    <td><?= $task['begin_date'] ?></td>
                    <td><?= $task['end_date'] ?></td>
                    <td class='status'>
                      <button class='btn <?= $statusClass ?> btn-sm'>
                        <?= $statusText ?>
                      </button> 
                    </td>
                    <td class='action'>
                      <div style="display: flex; gap: 10px;">
                        <button class='btn btn-info btn-view btn-sm wmg-70'>Details</button> 
                        <button class='btn btn-danger btn-delete btn-sm wmg-70'>Delete</button> 
                      </div>
                    </td>
                  </tr>

                <?php endforeach; ?>

                <?php else: ?>
                  <!-- No Blog Available -->
                  <td colspan="7" class='text-center'>No task available</td>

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
  <script src="<?php echo $cacheManager->parse('js/task-list.js'); ?>" type="module"></script>

</body>
</html>
