<?php 

    declare(strict_types=1);
    
    // Import Initializer File
    require_once __DIR__ . '/includes/init.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title><?= ucfirst($user['role']) ?> | Create Task</title>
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
                        <h1><b>Create Task</b></h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href=".">Home</a></li>
                        <li class="breadcrumb-item active">Create Task</li>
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
                            <h3 class="card-title">Supply Task Data</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="form-group">
                                <label for="name">Name</label>
                                <input data-type="alpha-numeric" type="text" name="name" class="form-control form-name form-data">
                            </div>
                            <div class="form-group">
                                <label for="description">Description</label>
                                <textarea data-type="text" name="description" class="form-control form-description form-data"></textarea>
                            </div>
                            <div class="form-group">
                                <label for="reward">Reward</label>
                                <input type="number" name="reward" class="form-control form-reward form-data" placeholder="Enter reward e.g NGN100, NGN1,000, ...">
                            </div>
                            <div class="form-group">
                                <label for="start">Start Date</label>
                                <input type="date" name="start" class="form-control form-start">
                            </div>
                            <div class="form-group">
                                <label for="end">End Date</label>
                                <input type="date" name="end" class="form-control form-end">
                            </div>
                        </div>
                        <!-- /.card-body -->
                        <div class="card-footer">
                            <div class="row">
                                <div class="col-12">
                                    <input type="button" value="Create Task" class="btn btn-success float-left btn-create mb-100 btn-sm">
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
            $('.form-description').summernote()
        })
    </script>

   <!-- Custom Scripts -->
   <script src="<?php echo $cacheManager->parse('js/create-task.js'); ?>" type="module"></script>
</body>
</html>