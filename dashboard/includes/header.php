<!-- header -->
<header class="z-[100] h-[--m-top] fixed top-0 left-0 w-full flex items-center bg-white/80 sky-50 backdrop-blur-xl border-b border-slate-200 dark:bg-dark2 dark:border-slate-800">
    <div class="flex items-center w-full xl:px-6 px-2 max-lg:gap-10">
        <div class="2xl:w-[--w-side] lg:w-[--w-side-sm]">
            <!-- left -->
            <div class="flex items-center gap-1"> 
                <!-- icon menu -->
                <button uk-toggle="target: #site__sidebar ; cls :!-translate-x-0" class="flex items-center justify-center w-8 h-8 text-xl rounded-full hover:bg-gray-100 xl:hidden dark:hover:bg-slate-600 group"> 
                    <ion-icon name="menu-outline" class="text-2xl group-aria-expanded:hidden"></ion-icon>
                    <ion-icon name="close-outline" class="hidden text-2xl group-aria-expanded:block"></ion-icon>
                </button>
                <div id="logo">
                    <a href="./"> 
                        <h1><?= env('APP_NAME') ?></h1>
                    </a>
                </div>
            </div>
        </div>
        <div class="flex-1 relative">
            <div class="max-w-[1220px] mx-auto flex items-center">
                <!-- search -->
                <div id="search--box" class="xl:w-[680px] sm:w-96 sm:relative rounded-xl overflow-hidden z-20 bg-secondery max-md:hidden w-screen left-0 max-sm:fixed max-sm:top-2 dark:!bg-white/5">
                    <ion-icon name="search" class="absolute left-4 top-1/2 -translate-y-1/2"></ion-icon>
                    <input type="text" placeholder="Search <?= env('APP_NAME') ?>...." class="w-full !pl-10 !font-normal !bg-transparent h-12 !text-sm page-search">
                </div>  

                <!-- header icons -->
                <div class="flex items-center sm:gap-4 gap-2 absolute right-5 top-1/2 -translate-y-1/2 text-black">
                    <!-- create -->
                    <button type="button" class="sm:p-2 p-1 rounded-full relative sm:bg-secondery dark:text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 max-sm:hidden">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"></path>
                            </svg>
                        <ion-icon name="add-circle-outline" class="sm:hidden text-2xl "></ion-icon>
                    </button>

                    <!-- notification -->
                    <button type="button" class="sm:p-2 p-1 rounded-full relative sm:bg-secondery dark:text-white btn-notification" uk-tooltip="title: Notification; pos: bottom; offset:6">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6 max-sm:hidden">
                            <path d="M5.85 3.5a.75.75 0 00-1.117-1 9.719 9.719 0 00-2.348 4.876.75.75 0 001.479.248A8.219 8.219 0 015.85 3.5zM19.267 2.5a.75.75 0 10-1.118 1 8.22 8.22 0 011.987 4.124.75.75 0 001.48-.248A9.72 9.72 0 0019.266 2.5z" />
                            <path fill-rule="evenodd" d="M12 2.25A6.75 6.75 0 005.25 9v.75a8.217 8.217 0 01-2.119 5.52.75.75 0 00.298 1.206c1.544.57 3.16.99 4.831 1.243a3.75 3.75 0 107.48 0 24.583 24.583 0 004.83-1.244.75.75 0 00.298-1.205 8.217 8.217 0 01-2.118-5.52V9A6.75 6.75 0 0012 2.25zM9.75 18c0-.034 0-.067.002-.1a25.05 25.05 0 004.496 0l.002.1a2.25 2.25 0 11-4.5 0z" clip-rule="evenodd" />
                        </svg>
                        <!--<div class="absolute top-0 right-0 -m-1 bg-red-600 text-white text-xs px-1 rounded-full">-->
                            <?php if ($isLoggedIn): ?>
                                <?php
                                    $unreadNotifications = $notificationModel->countUnreadGroupedById($userId);
                                ?>
                                <?php if ($unreadNotifications > 0): ?>
                                    <div class="absolute top-0 right-0 -m-1 bg-red-600 text-white text-xs px-1 rounded-full notification-bell-top">
                                        <?= $unreadNotifications ?>
                                    </div>
                                <?php endif; ?>
                            <?php endif; ?>
                        <!--</div>-->
                        <ion-icon name="notifications-outline" class="sm:hidden text-2xl"></ion-icon>
                    </button> 
                    <div class="hidden bg-white pr-1.5 rounded-lg drop-shadow-xl dark:bg-slate-700 md:w-[365px] w-screen border2" uk-drop="offset:6;pos: bottom-right; mode: click; animate-out: true; animation: uk-animation-scale-up uk-transform-origin-top-right ">
                        <!-- heading -->
                        <div class="flex items-center justify-between gap-2 p-4 pb-2">
                            <h3 class="font-bold text-xl">Notifications</h3>
                            <div class="flex gap-2.5"> 
                                <button type="button" class="p-1 flex rounded-full focus:bg-secondery dark:text-white"> <ion-icon class="text-xl" name="ellipsis-horizontal"></ion-icon> </button>
                                <div  class="w-[280px] group" uk-dropdown="pos: bottom-right; animation: uk-animation-scale-up uk-transform-origin-top-right; animate-out: true; mode: click; offset:5"> 
                                    <nav class="text-sm"> 
                                        <a href="#"> <ion-icon class="text-xl shrink-0 btn-notification-mark" name="checkmark-circle-outline"></ion-icon>  Mark all as read</a>  
                                        <a href="#"> <ion-icon class="text-xl shrink-0" name="settings-outline"></ion-icon> Notification setting</a>  
                                        <a href="#"> <ion-icon class="text-xl shrink-0" name="notifications-off-outline"></ion-icon> Mute Notification </a>  
                                    </nav>
                                </div> 
                            </div>
                        </div>
                        <div class="text-sm h-[400px] w-full overflow-y-auto pr-2">
                            <!-- contents list -->
                            <div class="pl-2 p-1 text-sm font-normal dark:text-white">
                                <?php if ($isLoggedIn): ?>
                                    <?php
                                        // Get notifications
                                        $notifications = $notificationModel->getAllById($userId);
                                    ?>
                                    <?php if (!empty($notifications)): ?>
                                        <?php foreach ($notifications as $notification): ?>
                                            <?php
                                                $type = $notification['notification_type'];
                                                $details = $notification['notification_details'];
                                                $timestamp = $timeManager->format($notification['created_at']);
                                            ?>

                                            <!-- Timeline Item -->
                                            <a href='#' class='relative flex items-center gap-3 p-2 duration-200 rounded-xl pr-10 hover:bg-secondery dark:hover:bg-white/10 bg-teal-500/5'>
                                                <div class='relative w-12 h-12 shrink-0'> 
                                                    <img src='../assets/img/notification.png' alt='' class='object-cover w-full h-full rounded-full'>
                                                </div>
                                                <div class='flex-1'>
                                                    <p><?= $details ?></p>
                                                    <div class='text-xs text-gray-500 mt-1.5 dark:text-white/80'><?= $timestamp ?></div>
                                                    <div class='w-2.5 h-2.5 bg-teal-600 rounded-full absolute right-3 top-5'></div>
                                                </div>
                                            </a>
                                            <br>
                                            <!-- END Timeline Item -->

                                        <?php endforeach; ?>

                                    <?php else: ?>
                                        <!-- No Notifications -->
                                        <div class="d-flex justify-content-center align-items-center">
                                            <p>No notification available</p>
                                        </div>
                                    <?php endif; ?>
                                    <!--- ./ End of notification -->
                                <?php endif; ?>
                            </div>
                        </div> 
                        <!-- footer -->
                        <a href="#">
                            <div class="text-center py-4 border-t border-slate-100 text-sm font-medium text-blue-600 dark:text-white dark:border-gray-600">  View Notifications </div>
                        </a>
                        <div class="w-3 h-3 absolute -top-1.5 right-3 bg-white border-l border-t rotate-45 max-md:hidden dark:bg-dark3 dark:border-transparent"></div>
                    </div>

                    <!-- profile -->
                    <div  class="rounded-full relative bg-secondery cursor-pointer shrink-0">
                        <img src='<?= $profile ?>' class='sm:w-9 sm:h-9 w-7 h-7 rounded-full shadow shrink-0'/>
                    </div>
                    <div  class="hidden bg-white rounded-lg drop-shadow-xl dark:bg-slate-700 w-64 border2" uk-drop="offset:6;pos: bottom-right;animate-out: true; animation: uk-animation-scale-up uk-transform-origin-top-right ">
                        <a href="#">
                            <div class="p-4 py-5 flex items-center gap-4">
                                <img src='<?= $profile ?>' class='w-10 h-10 rounded-full shadow' />
                                <div class="flex-1">
                                    <h4 class="text-sm font-medium text-black">
                                        <?= $fullName ?>
                                    </h4>
                                    <div class="text-sm mt-1 text-blue-600 font-light dark:text-white/70">
                                        <?= ucfirst($role) ?>
                                    </div>
                                </div>
                            </div>
                        </a>
                        <hr class="dark:border-gray-600/60">
                        <nav class="p-2 text-sm text-black font-normal dark:text-white">
                            <a href="profile">
                                <div class="flex items-center gap-2.5 hover:bg-secondery p-2 px-2.5 rounded-md dark:hover:bg-white/10"> 
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    Profile
                                </div>
                            </a>
                            <a href="support">
                                <div class="flex items-center gap-2.5 hover:bg-secondery p-2 px-2.5 rounded-md dark:hover:bg-white/10"> 
                                    <!-- User Icon SVG -->
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 7.5a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.25a8.25 8.25 0 0115 0" />
                                    </svg>
                                    Help Center
                                </div>
                            </a>
                            <button type="button" class="w-full">
                                <div class="flex items-center gap-2.5 hover:bg-secondery p-2 px-2.5 rounded-md dark:hover:bg-white/10"> 
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" />
                                    </svg>
                                    Night mode
                                    <span class="bg-slate-200/40 ml-auto p-0.5 rounded-full w-9 dark:hover:bg-white/20">
                                        <span class="bg-white block h-4 relative rounded-full shadow-md w-2 w-4 dark:bg-blue-600"></span>
                                    </span>
                                </div>
                            </button>   
                            <hr class="-mx-2 my-2 dark:border-gray-600/60">
                            <a href="#!" class="btn-header-logout">
                                <div class="flex items-center gap-2.5 hover:bg-secondery p-2 px-2.5 rounded-md dark:hover:bg-white/10"> 
                                    <svg class="w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                    </svg>
                                    Log Out 
                                </div>
                            </a>
                        </nav>
                    </div> 
                </div>
            </div> 
        </div>
    </div>
</header>