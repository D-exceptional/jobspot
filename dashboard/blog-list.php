<?php 

  declare(strict_types=1);
  
  // Import Necessary Models
  use App\Models\Blog;

  // Import Initializer File
  require_once __DIR__ . '/includes/init.php';

  // Initialize Necessary Models
  $blogModel = $app->container()->get(Blog::class); 

  // Get status and page ID from URL
  $status = isset($_GET['status']) ? (string)$_GET['status'] : "Active";
  $page   = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;

  // List Blogs
  $blogList = $blogModel->findByStatus($status, $page);
?> 

<!DOCTYPE html>
<html lang="en" style='overflow-x: hidden !important;width: 100vw;height: 100vh;'>
<head>
  <title><?= ucfirst($user['role']) ?> | Blogs</title>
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
            <h1><b><?= $status ?> Blogs</b></h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href=".">Home</a></li>
              <li class="breadcrumb-item active"><?= $status ?> Blogs</li>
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
          <h3 class="card-title"><?= $status ?> Blogs</h3>
          <div class="card-tools">
            <?php if (!empty($blogList)): ?>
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
                <th>Category</th>
                <th>Status</th>
                <th>Reads</th>
                <th>Likes</th>
                <th>Shares</th>
                <th>Created</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($blogList)): ?>
                <!-- Display All Blogs -->
                <?php foreach ($blogList as $blog): ?>

                  <tr class='content-row' data-id='<?= $blog['blog_id'] ?>'>
                    <td>#</td>
                    <td class='title'><?= $blog['title'] ?></td>
                    <td class='category'><?= $blog['category'] ?></td>
                    <td class='status'>
                      <button class='btn <?= ($blog['blog_status'] === 'Active') ? 'btn-success' : 'btn-danger' ?> btn-sm'>
                        <?= $blog['blog_status'] ?>
                      </button> 
                    </td>
                    <td class='reads'><?= $numberManager->format((int)$blog['read_count'] ?? 0); ?></td>
                    <td class='likes'><?= $numberManager->format((int)$blog['like_count'] ?? 0); ?></td>
                    <td class='shares'><?= $numberManager->format((int)$blog['share_count'] ?? 0); ?></td>
                    <td><?= $blog['created_at'] ?></td>
                    <td class='action'>
                      <div style="display: flex; gap: 10px;">
                        <?= ($blog['blog_status'] === 'Active') 
                          ? "<button class='btn bg-primary color-white btn-sm btn-action w-150'>Disapprove</button>" 
                          : "<button class='btn bg-primary color-white btn-sm btn-action w-150'>Approve</button>"
                        ?>
                        <button class='btn btn-info btn-view btn-sm wmg-70'>Details</button> 
                        <button class='btn btn-danger btn-delete btn-sm wmg-70'>Delete</button> 
                      </div>
                    </td>
                  </tr>

                <?php endforeach; ?>

                <?php else: ?>
                  <!-- No Blog Available -->
                  <td colspan="9" class='text-center'>No blog available</td>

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
  <script src="<?php echo $cacheManager->parse('js/blog-list.js'); ?>" type="module"></script>

</body>
</html>
