<?php 

  declare(strict_types=1);
  
  // Import Necessary Models
  use App\Models\Mail;

  // Import Initializer File
  require_once __DIR__ . '/includes/init.php';

  // Initialize Necessary Models
  $mailModel = $app->container()->get(Mail::class);

  // Get counts
  $totalInbox  = $mailModel->countInbox($email);
  $totalOutbox = $mailModel->countOutbox($fullname);

  // Get users
  $allRoles = [
    'Admin', 
    'User', 
    'Leader', 
    'Worker', 
    'Dermatologist', 
    'Doctor', 
    'Freelancer', 
    'Lawyer', 
    'Therapist', 
    'Vendor'
  ];
?>  

<!DOCTYPE html>
<html lang="en">
<head>
  <title><?= ucfirst($user['role']) ?> | Compose Message</title>
  <?php include 'includes/head.php'; ?>
  <!-- Custom Styles -->
  <link rel="stylesheet" href="<?php echo $cacheManager->parse('../assets/css/admin/mail.css'); ?>">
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
              <h1><b>Compose</b></h1>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href=".">Home</a></li>
                <li class="breadcrumb-item active">Compose</li>
              </ol>
            </div>
          </div>
        </div><!-- /.container-fluid -->
      </section>

      <!-- Main content -->
      <section class="content" style='overflow-y: auto !important;box-sizing: border-box;'>
        <div class="container-fluid">
          <div class="row" style="height: 550px;">
            <div class="col-md-3">
              <a href="mailbox" class="btn btn-primary btn-block mb-3">Back to Inbox</a>

              <div class="card">
                <div class="card-header">
                  <h3 class="card-title">Folders</h3>

                  <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                      <i class="fas fa-minus"></i>
                    </button>
                  </div>
                </div>
                <div class="card-body p-0">
                  <ul class="nav nav-pills flex-column">
                    <li class="nav-item active">
                      <a href="mailbox" class="nav-link">
                        <i class="fas fa-inbox"></i> Inbox
                        <span class="badge bg-primary float-right">
                          <?= $numberManager->format($totalInbox) ?>
                        </span>
                      </a>
                    </li>
                    <li class="nav-item">
                      <a href="./mail-sent" class="nav-link">
                        <i class="far fa-envelope"></i> Sent
                        <span class="badge bg-primary float-right">
                          <?= $numberManager->format($totalOutbox) ?>
                        </span>
                      </a>
                    </li>
                  </ul>
                </div>
                <!-- /.card-body -->
              </div>
              <!-- /.card -->
            </div>
            <!-- /.col -->
            <div class="col-md-9">
              <div class="card card-primary card-outline">
                <div class="card-header">
                  <h3 class="card-title">Compose New Message</h3>
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                  <div class="form-group">
                    <input class="form-control form-recipient" value="Choose recipients">
                  </div>
                  <div class="form-group">
                    <input class="form-control form-subject" placeholder="Subject:">
                  </div>
                  <div class="form-group">
                      <textarea class="form-control form-message" style="height: 300px"></textarea>
                  </div>
                  <div class="form-group">
                    <div class="btn btn-default btn-file">
                      <i class="fas fa-paperclip"></i> Attachment
                      <input type="file" class="form-attachment">
                    </div>
                    <p class="help-block">Max. 32MB</p>
                  </div>
                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                  <div class="float-right">
                    <!--<button type="button" class="btn btn-default"><i class="fas fa-pencil-alt"></i> Draft</button>-->
                    <button type="button" class="btn btn-primary btn-send" data-name="<?= $fullname ?>"><i class="far fa-envelope"></i> Send</button>
                  </div>
                  <button type="button" class="btn btn-default btn-discard"><i class="fas fa-times"></i> Discard</button>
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
    <!-- /.content-wrapper -->

    <!-- Footer section -->
    <?php include 'includes/footer.php'; ?>

    <div class='mail-overlay d-none'>
      <div class='main-content'>
        <div class='main-content-select'>

          <?php foreach ($allRoles as $role): ?>

            <?php
              $roleTitle = strtolower($role);
            ?>

            <div class="views" data-target='<?= $roleTitle ?>'><?= $role ?></div>

          <?php endforeach; ?>

        </div>
        <div class='main-content-header'>
          <div class='main-content-header-text'>
            Send to everyone
          </div>
          <div class='main-content-header-icon'>
            <input type='checkbox' class='send-to-all'>
          </div>
        </div>
        <div class='main-content-view'>
          <div class='main-content-inner'>
            <!------- Display All Roles Here -------->
            <?php foreach ($allRoles as $role): ?>

              <?php
                $roleTitle = strtolower($role);
                $roleList  = $userModel->allByRole($role);
              ?>

              <div class='user-view <?= $roleTitle?>-section-view'>
                <div class='user-view-header'>
                  <div class='user-view-header-text'><?= $role ?>s Only</div>
                  <div class='user-view-header-icon'>
                    <input type='text' class="user-search" name="search-<?= $roleTitle ?>" placeholder="Search <?= $roleTitle ?>...">
                    <input type='checkbox' class="sub-checkbox" name="send-all-<?= $roleTitle ?>" data-target='<?= $roleTitle ?>'>
                  </div>
                </div>
                <div class='user-scroll <?= $roleTitle ?>-section'>

                  <?php if (!empty($roleList)): ?>

                    <?php foreach ($roleList as $member): ?>

                      <?php
                        $recipientFullname = $member['fullname'];
                        $displayAvatar     = "../assets/img/avatar.jpg";
                      ?>

                      <div class='user-card' data-id='<?= $member['user_id'] ?>' data-member='<?= $role ?>'>
                        <div class='user-card-image' title='<?= $member['email'] ?>'>
                          <img src='<?= $displayAvatar ?>' alt='<?= $roleTitle ?>-image'>
                        </div>
                        <div class='user-card-name'><?= $recipientFullname ?></div>
                        <div class='user-card-select'>
                          <input type='checkbox' class='add-user'>
                          <p class='email-address'><?= $member['email'] ?></p>
                        </div>
                      </div>

                    <?php endforeach; ?>

                  <?php else: ?>
                    <!-- No member available -->
                    <td class='text-center'>No <?= $roleTitle ?> available</td>

                  <?php endif; ?>

                </div>
              </div>

            <?php endforeach; ?>

          </div>
        </div>

        <div class='main-content-close'><i class='fa fa-times'></i></div>
      </div>
    </div>

  <div class="email-preview"></div>

  <!-- Page specific script -->
  <script>
    $(function () {
      // Add text editor
      $('.form-message').summernote();
    })
  </script>

  <!-- Custom Scripts -->
  <script src="<?php echo $cacheManager->parse('./js/mail-compose.js'); ?>" type='module'></script>
</body>
</html>
