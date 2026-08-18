<?php 

    declare(strict_types=1);
    
    // Import Necessary Models
    use App\Models\Category;

    // Import Initializer File
    require_once __DIR__ . '/includes/init.php';

    // Initialize Necessary Models
    $categoryModel = $app->container()->get(Category::class); 

    // Get Category Data
    $allCategories = $categoryModel->all();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title><?= ucfirst($user['role']) ?> | Create Blog</title>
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
                        <h1><b>Create Blog</b></h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href=".">Home</a></li>
                        <li class="breadcrumb-item active">Create Blog</li>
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
                            <h3 class="card-title">Supply Blog Data</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="form-group">
                                <label for="name">Title</label>
                                <input data-type="alpha-numeric" type="text" name="name" class="form-control form-title form-data">
                            </div>
                            <div class="form-group">
                                <label for="category">Category</label>
                                <select name="category" class="form-control form-category">
                                    <option value="">Select category</option>
                                    <?php if (!empty($allCategories)): ?>
                                        <!-- Display All Products -->
                                        <?php foreach ($allCategories as $category): ?>

                                            <option value="<?= $category['category_name'] ?>"><?= $category['category_name'] ?></option>

                                            <?php endforeach; ?>

                                            <?php else: ?>
                                            <!-- No Product Available -->
                                            <option value="">No category available</option>

                                    <?php endif; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="description">Article</label>
                                <textarea data-type="text" name="description" class="form-control form-article form-data"></textarea>
                            </div>
                            <div class="form-group">
                                <label for="mediaInput">Banner (Image)</label>
                                <input type="file" name="form-file" class="form-control form-file" />
                            </div>
                        </div>
                        <!-- /.card-body -->
                        <div class="card-footer">
                            <div class="row">
                                <div class="col-12">
                                    <input type="button" value="Create Blog" class="btn btn-success float-left btn-create mb-100 btn-sm">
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

    <!-- Page specific script -->
    <script>
        $(function () {
            //Add text editor
            $('.form-article').summernote()
        })
    </script>

   <!-- Custom Scripts -->
   <script src="<?php echo $cacheManager->parse('js/create-blog.js'); ?>" type="module"></script>
</body>
</html>