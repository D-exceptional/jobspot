<?php 

    declare(strict_types=1);
    
    // Import Necessary Models
    use App\Models\Blog;
  
    // Import Initializer File
    require_once __DIR__ . '/includes/init.php';

    // Initialize Necessary Models
    $blogModel = $app->container()->get(Blog::class);

    // Get blog ID from URL
    $blogId = isset($_GET['blogId']) && is_numeric($_GET['blogId']) ? (int)$_GET['blogId'] : null;

    // Get blog details
    $blogDetails = $blogModel->findOne($blogId);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title><?= ucfirst($user['role']) ?> | Blog Details</title>
    <?php include 'includes/head.php'; ?>
</head>
<body class="hold-transition sidebar-mini">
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
                        <h1><b>Blog Details</b></h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href=".">Home</a></li>
                        <li class="breadcrumb-item active">Blog Details</li>
                        </ol>
                    </div>
                    </div>
                </div><!-- /.container-fluid -->
            </section>

            <!-- Main content -->
            <section class="content content-view">
                <div class="container-fluid">
                    <div class="row h-550">
                    <!-- /.col -->
                    <div class="col-md-9">
                        <div class="card card-primary card-outline">
                        <div class="card-header">
                            <h3 class="card-title">Blog Details</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="form-group">
                                <label for="title">Title</label>
                                <input data-type="alpha-numeric" type="text" name="title" class="form-control form-title" value="<?= $blogDetails['title'] ?>">
                            </div>
                            <div class="form-group">
                                <label for="article">Article</label>
                                <textarea data-type="text" name="article" class="form-control form-article">
                                    <?= $blogDetails['article'] ?>
                                </textarea>
                            </div>
                            <div class="form-group">
                                <label for="category">Category</label>
                                <select name="category" class="form-control form-category" disabled>
                                    <option value="<?= $blogDetails['category'] ?>"><?= $blogDetails['category'] ?></option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="reads">Reads</label>
                                <input type="text" name="reads" class="form-control form-reads" value="<?= $numberManager->format((float)$blogDetails['read_count'] ?? 0); ?>" disabled>
                            </div>
                            <div class="form-group">
                                <label for="likes">Likes</label>
                                <input type="text" name="likes" class="form-control form-likes" value="<?= $numberManager->format((float)$blogDetails['like_count'] ?? 0); ?>" disabled>
                            </div>
                            <div class="form-group">
                                <label for="shares">Shares</label>
                                <input type="text" name="shares" class="form-control form-shares" value=" <?= $numberManager->format((int)$blogDetails['share_count'] ?? 0); ?>" disabled>
                            </div>
                            <div class="form-group">
                                <label for="status">Status</label>
                                <input type="text" name="status" class="form-control form-status" value="<?= $blogDetails['blog_status'] ?>" disabled>
                            </div>
                            <div class="form-group">
                                <label for="created">Created</label>
                                <input type="text" name="created" class="form-control form-created" value="<?= $blogDetails['created_at'] ?>" disabled>
                            </div>
                            <div class="form-group">
                                <label for="updated">Updated</label>
                                <input type="text" name="updated" class="form-control form-updated" value="<?= $blogDetails['updated_at'] ?>" disabled>
                            </div>
                            <div class="form-group">
                                <label for="mediaInput">Media</label>
                                    <div class="row media-row">
                                        <?php if (!is_null($blogDetails['banner'])): ?>
                                            <div class="media-card" data-id="<?= $blogDetails['blog_id'] ?>">
                                                <div class="media-content">
                                                    <img src="<?= $blogDetails['banner'] ?>" alt='Blog Image'>
                                                </div>
                                                <div class="media-icons">
                                                    <i class="fa fa-expand"></i>
                                                    <i class="fa fa-retweet"></i>
                                                    <i class="fa fa-angle-right"></i>
                                                    <input type="file" class="form-control" accept="image/*"  hidden>
                                                </div>
                                                <div class="card-overlay"><p>Processing...</p></div>
                                            </div>

                                            <?php else: ?>
                                                <!-- No Media Available -->
                                                <input type="text"class="form-control" value="No media found for this product" disabled>

                                        <?php endif; ?>
                                    </div>
                            </div>
                        </div>
                        <!-- /.card-body -->
                        <div class="card-footer">
                            <div class="row">
                                <div class="col-12">
                                    <input type="button" value="Update Details" class="btn btn-success float-left btn-update mb-100">
                                </div>
                            </div>
                        </div>
                        <!-- /.card-footer -->
                        </div>
                        <!-- /.card -->
                    </div>
                    <!-- /.col -->
                    </div>
                    <!-- /.row -->
                </div><!-- /.container-fluid -->
            </section>
            <!-- /.content -->
        </div>
    </div>
    <!-- ./wrapper -->

    <!-- Footer section -->
    <?php include 'includes/footer.php'; ?>

    <div class='overlay'>
        <div class="zoom-container"></div>
        <div class='close-overlay'>
            <i class='fa fa-times' aria-hidden='true'></i>
        </div>
    </div>

    <!-- Page specific script -->
    <script>
        $(function () {
            //Add text editor
            $('.form-article').summernote();
        })
    </script>

   <!-- Custom Scripts -->
   <script src="<?php echo $cacheManager->parse('js/blog-view.js'); ?>" type="module"></script>
</body>
</html>