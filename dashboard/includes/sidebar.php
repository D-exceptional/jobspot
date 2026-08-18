  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4 bg-primary overlow-y-auto overlow-x-hidden">
    <!-- Brand Logo -->
    <a href="#" class="brand-link">
       <img src="../assets/img/logo.jpg" alt="AdminLTE Logo" class="brand-image img-circle elevation-3 w-35 h-40 border-radius-50 opacity-9">
      <span class="brand-text font-weight-light"><?= env('APP_NAME') ?></span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar h-550 overlow-x-hidden">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <?php if ($isLoggedIn): ?>
            <img src='<?= $profile ?? '../assets/img/header-bg.jpg' ?>' class='img-circle elevation-2 wmg-70 hmg-70 border-radius-50 border-profile' alt='Admin Image'>
          <?php endif; ?>
        </div>
        <div class="info">
          <?php if ($isLoggedIn): ?>
            <a href='./profile' class='d-block overflow-none nowrap ellipsis'><?= $fullname ?? ucfirst($user['role']) ?></a>
          <?php endif; ?>
          <p class="color-gray"><?= ucfirst($user['role']) ?></p>
        </div>
      </div>
     
      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <li class="nav-item">
            <a href="." class="nav-link">
              <i class="nav-icon fas fa-home"></i>
              <p>Dashboard</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-plus"></i>
              <p>
                Create
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="./create-task" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Task</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./create-blog" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Blog</p>
                </a>
              </li>
            </ul>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-bullhorn"></i>
              <p>
                Campaigns
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="./mail-compose" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Push</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>SMS</p>
                </a>
              </li>
            </ul>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-hourglass"></i>
              <p>
                Approvals
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="./approval?channel=Admin" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Admin</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./approval?channel=Leader" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Leader</p>
                </a>
              </li>
            </ul>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-rss"></i>
              <p>
                Blog
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="./blog-list?status=Active" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Active</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./blog-list?status=Pending" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Pending</p>
                </a>
              </li>
            </ul>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-tasks"></i>
              <p>
                Task
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="./task-list?status=Active" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Active</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./task-list?status=Expired" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Expired</p>
                </a>
              </li>
            </ul>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-users"></i>
              <p>
                People
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <?php if (in_array($user['role'], ['admin'])): ?>
                <li class="nav-item">
                  <a href="./users?role=Admin" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Admins</p>
                  </a>
                </li>
              <?php endif; ?>
              <li class="nav-item">
                <a href="./users?role=Leader" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Leaders</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./users?role=User" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Users</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./users?role=Worker" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Workers</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./users?role=Doctor" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Doctor</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./users?role=Dermatologist" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Dermatologist</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./users?role=Freelancer" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Freelancer</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./users?role=Lawyer" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Lawyer</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./users?role=Therapist" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Therapist</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./users?role=Vendor" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Vendor</p>
                </a>
              </li>
            </ul>
          </li>
          <?php if ($user['role'] === 'admin'): ?>
            <li class="nav-item">
              <a href="#" class="nav-link">
                <i class="nav-icon fas fa-wallet"></i>
                <p>
                Payouts
                  <i class="fas fa-angle-left right"></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
                <li class="nav-item">
                  <a href="./payouts?status=Pending" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Pending</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="./payouts?status=Completed" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Completed</p>
                  </a>
                </li>
              </ul>
            </li>
          <?php endif; ?>
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-envelope-open"></i>
              <p>
                Mail
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="./mailbox" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Inbox</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./mail-compose" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Compose</p>
                </a>
              </li>
            </ul>
          </li>
          <li class="nav-item">
            <a href="./profile" class="nav-link">
              <i class="fas fa-cog nav-icon"></i>
              <p>Profile</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link logout">
              <i class="nav-icon fas fa-arrow-right"></i>
              <p>Logout</p>
            </a>
          </li>
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>