<?php

    declare(strict_types=1);
    
    // Import necessary files and initialize variables
    use App\Models\Task;

    // Include the initialization file which sets up autoloading, database connection, and session management
    include_once __DIR__ . '/includes/init.php';

    // Initialize Necessary Models
    $taskModel = $app->container()->get(Task::class);

    // Get requested page from the URL, default to 1
    $page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;

    // Get tasks
    $taskList = $taskModel->fetchTasks($userId, $page);

    // Get today's date
    $today = date('Y-m-d');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title><?= env('APP_NAME') ?> | Task</title>
    <!-- Head Section File -->
    <?php include_once __DIR__ . '/includes/head.php'; ?>
    <!-- Customized Stylesheets -->
    <link rel="stylesheet" href="<?php echo $cacheManager->parse('../assets/css/dashboard/tables.css'); ?>">   
    <link rel="stylesheet" href="<?php echo $cacheManager->parse('../assets/css/modal.css'); ?>">  
</head>
<body>
    <div id="wrapper">
        <!-- Include the components file which contains the header and sidebar -->
        <?php include_once __DIR__ . '/includes/components.php'; ?>

        <!-- main contents -->
        <main id="site__main" class="2xl:ml-[--w-side]  xl:ml-[--w-side-sm] p-2.5 h-[calc(100vh-var(--m-top))] mt-[--m-top]">
            <div class="flex max-lg:flex-col 2xl:gap-12 gap-10 2xl:max-w-[1220px] max-w-[1065px] mx-auto" id="js-oversized">
                <div class="flex-1">
                    <div class="page-heading">
                        <h1 class="page-title">Paid Tasks</h1>
                        <nav class="nav__underline">
                            <ul uk-tab class="group" uk-switcher="connect: #ttabs ; animation: uk-animation-slide-right-medium, uk-animation-slide-left-medium"> 
                                <li class="task-switch" data-type="all"><a href="#">All</a></li>
                                <li class="task-switch" data-type="active"><a href="#">Active</a></li>
                                <li class="task-switch" data-type="expired"><a href="#">Expired</a></li>
                                <li class="task-switch load-more" data-type="load"><a href="#">Load More</a></li>
                                <li><a href="#"><input type="text" class="task-search" placeholder="Search task" style="width: 120px;"></a></li>
                            </ul> 
                        </nav>
                    </div>
    
                    <!-- recomended writters-->
                    <div class="bg-secondery p-6 rounded-md mt-8 shadow dark:bg-dark2 table-container">
                        <!--<div class="grid sm:grid-cols-1 gap-3 mt-4">-->
                            <table>
                                <thead>
                                    <tr>
                                        <th>S/N</th>
                                        <th>Task Name</th>
                                        <th>Task Reward</th>
                                        <th>Start Date</th>
                                        <th>End Date</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($taskList)): ?>

                                        <?php foreach ($taskList as $task): ?>

                                            <?php
                                                $taskID           = $task['task_id'];
                                                $task_name        = $task['task_name'];
                                                $task_reward      = $task['task_reward'];
                                                $start_date       = $task['begin_date'];
                                                $end_date         = $task['end_date'];
                                                $task_status      = $task['task_global_status'];

                                                $user_participation = !is_null($task['participant_id']);
                                                $is_expired = ($end_date < $today);
                                                // $status = $is_expired ? 'Expired' : 'Active';
                                            ?>

                                            <tr class="tasks" data-id="<?= $taskID ?>">

                                                <td>#</td>
                                                <td class="title"><?= htmlspecialchars($task_name) ?></td>
                                                <td><?= $currencyManager->format((float)$task_reward ?? 0); ?></td>
                                                <td><?= $start_date ?></td>
                                                <td><?= $end_date ?></td>

                                                <!-- STATUS -->
                                                <td class="status">
                                                    <?php if ($is_expired): ?>
                                                        <button type="button" class="btn-error btn-sm" disabled>
                                                            Expired
                                                        </button>
                                                    <?php else: ?>
                                                        <button type="button" class="btn-success btn-sm" disabled>
                                                            Active
                                                        </button>
                                                    <?php endif; ?>
                                                </td>

                                                <!-- ACTION -->
                                                <td class="action" style="white-space: nowrap !important;">

                                                    <?php if ($user_participation): ?>

                                                        <button type="button" class="btn-success btn-sm" disabled>
                                                            <i class="fa fa-check" aria-hidden="true"></i>
                                                            Done
                                                        </button>

                                                    <?php else: ?>

                                                        <?php if ($is_expired): ?>

                                                            <button type="button" class="btn-error btn-sm" disabled>
                                                                Undone
                                                            </button>

                                                        <?php else: ?>

                                                            <button type="button" class="btn-info participate-btn btn-sm" data-task-id="<?= $taskID ?>">
                                                                Perform Task
                                                            </button>

                                                            <input type="text"
                                                                class="form-control task-link-input"
                                                                placeholder="Enter task link"
                                                                hidden />

                                                        <?php endif; ?>

                                                    <?php endif; ?>

                                                    <button type="button" class="btn-info btn-description btn-sm">
                                                        View Description
                                                    </button>
                                                </td>
                                            </tr>

                                        <?php endforeach; ?>

                                    <?php else: ?>

                                        <tr>
                                            <td colspan="7" class="text-center">No tasks available</td>
                                        </tr>

                                    <?php endif; ?>

                                </tbody>
                            </table>
                        <!--</div>-->
                    </div>
                </div>
            </div>
        </main>
    </div>
    
    <div class='overlay d-none'>
        <div class='task-modal'>
            <div class='task-text'></div>
        </div>
       <div class='modal-close'><i class="fa fa-times"></i></div>
    </div>
    
    <!-- Footer Section File -->
    <?php include_once __DIR__ . '/includes/footer.php'; ?>

    <!-- Custom JavaScript -->
    <script type="module" src="<?php echo $cacheManager->parse('assets/js/task.js'); ?>"></script>

</body>
</html>