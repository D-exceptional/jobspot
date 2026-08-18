<?php

declare(strict_types=1);

// Import middleware, validation and controller classes
use App\Http\Middlewares\{
    AuthMiddleware,
    CsrfMiddleware,
    RateLimitMiddleware,
    ValidationMiddleware,
};

// Import controllers
use App\Http\Controllers\{
    UserController,
    NotificationController,
    CategoryController,
    BlogController,
    WalletController,
    MailController,
    TaskController,
    TestController,
};

// Import blog validations
use App\Validations\Rules\Blog\{
    CreateBlogRequest,
    DeleteBlogRequest,
    FindByBlogStatusRequest,
    FindByBlogUserRequest,
    FindOneBlogRequest,
    UpdateBannerRequest,
    UpdateCounterRequest,
    UpdateBlogDetailsRequest,
    UpdateBlogStatusRequest,
};

// Import category validations
use App\Validations\Rules\Category\{
    CreateCategoryRequest,
    DeleteCategoryRequest,
    UpdateCategoryRequest,
};

// Import mail validations
use App\Validations\Rules\Mail\{
    DeleteMailRequest,
    GetInboxRequest,
    GetMailRequest,
    GetOutboxRequest,
    SubscribeMailRequest,
};

// Import notification validations
use App\Validations\Rules\Notification\{
    CreateNotificationRequest,
    FetchByIdRequest,
    GetUnreadRequest,
};

// Import task validations
use App\Validations\Rules\Task\{
    AttemptTaskRequest,
    CreateTaskRequest,
    DeleteTaskRequest,
    FinalizeAttemptRequest,
    FindByTaskStatusRequest,
    FindOneTaskRequest,
    GetAttemptRequest,
    GetDescriptionRequest,
    LoadTaskRequest,
    UpdateAllTaskRequest,
    UpdateTaskDetailsRequest,
    UpdateTaskStatusRequest,
};

// Import user validations
use App\Validations\Rules\User\{
    ContactRequest,
    DeleteRequest,
    FetchRequest,
    LoginRequest,
    OtpRequest,
    PasswordRequest,
    ProfileRequest,
    RegisterRequest,
    ResetRequest,
    SocialRequest,
    StatusRequest,
    SubscribeRequest,
    SwitchRequest,
    UnsubscribeRequest,
    UpdateRequest,
};

// Import wallet validations
use App\Validations\Rules\Wallet\{
    BulkTransferRequest,
    CreatePaymentRequest,
    GetPaymentByReferenceRequest,
    GetPaymentsByChannelRequest,
    GetPaymentsByStatusRequest,
    GetPaymentsByTypeRequest,
    GetPaymentsByUserRequest,
    GetPaymentSummaryRequest,
    GetPayoutsByStatusRequest,
    RequestFundsRequest,
    SingleTransferRequest,
    UpdatePaymentDetailsRequest,
    VerifyPaymentAutoRequest,
    VerifyPaymentManualRequest,
};

// -------------------------------------------------
// TEST ROUTES
// ------------------------------------------------

$router->group('/api/test', function ($router) {
    $router->get('/ping', [TestController::class, 'ping'], [], 'api.test.ping');
    $router->get('/redis', [TestController::class, 'redis'], [], 'api.test.redis');
    $router->get('/event', [TestController::class, 'event'], [], 'api.test.event');
},
// Add all group middlewares here
[
    [RateLimitMiddleware::class, 'handle', ['scope' => 'api', 'userLimit' => 100, 'anonLimit' => 20]],
]);


// -------------------------------------------------
// USER ROUTES
// -------------------------------------------------

$router->group('/api/user', function ($router) {
    $router->get('/count', [UserController::class, 'count'], [
        [AuthMiddleware::class, 'handle', ['role' => ['admin']]],
    ], 'api.user.count');
    $router->get('/fetch', [UserController::class, 'fetch'], [
        [AuthMiddleware::class, 'handle', ['role' => ['admin']]],
        [ValidationMiddleware::class, 'handle', ['rules' => FetchRequest::rules()]]
    ], 'api.user.fetch');
    $router->post('/register', [UserController::class, 'register'], [
        [ValidationMiddleware::class, 'handle', ['rules' => RegisterRequest::rules()]]
    ], 'api.user.register');
    $router->post('/login', [UserController::class, 'login'], [
        [ValidationMiddleware::class, 'handle', ['rules' => LoginRequest::rules()]]
    ], 'api.user.login');
    $router->post('/otp', [UserController::class, 'otp'], [
        [ValidationMiddleware::class, 'handle', ['rules' => OtpRequest::rules()]]
    ], 'api.user.otp');
    $router->post('/logout', [UserController::class, 'logout'], [
        [AuthMiddleware::class, 'handle']
    ], 'api.user.logout');
    $router->post('/contact', [UserController::class, 'contact'], [
        [ValidationMiddleware::class, 'handle', ['rules' => ContactRequest::rules()]]
    ], 'api.user.contact');
    $router->post('/subscribe', [UserController::class, 'subscribe'], [
        [ValidationMiddleware::class, 'handle', ['rules' => SubscribeRequest::rules()]]
    ], 'api.user.subscribe');
    $router->put('/password/reset', [UserController::class, 'reset'], [
        [ValidationMiddleware::class, 'handle', ['rules' => ResetRequest::rules()]]
    ], 'api.user.password.reset');
    $router->put('/update', [UserController::class, 'update'], [
        [CsrfMiddleware::class, 'handle'],
        [ValidationMiddleware::class, 'handle', ['rules' => UpdateRequest::rules()]]
    ], 'api.user.update');
    $router->put('/profile', [UserController::class, 'profile'], [
        [AuthMiddleware::class, 'handle'],
        [CsrfMiddleware::class, 'handle'],
        [ValidationMiddleware::class, 'handle', ['rules' => ProfileRequest::rules()]]
    ], 'api.user.profile');
    $router->put('/social', [UserController::class, 'social'], [
        [CsrfMiddleware::class, 'handle'],
        [ValidationMiddleware::class, 'handle', ['rules' => SocialRequest::rules()]]
    ], 'api.user.social');
    $router->put('/password/change', [UserController::class, 'password'], [
        [CsrfMiddleware::class, 'handle'],
        [ValidationMiddleware::class, 'handle', ['rules' => PasswordRequest::rules()]]
    ], 'api.user.password.change');
    $router->put('/status', [UserController::class, 'status'], [
        [AuthMiddleware::class, 'handle', ['role' => ['admin']]], 
        [CsrfMiddleware::class, 'handle'],
        [ValidationMiddleware::class, 'handle', ['rules' => StatusRequest::rules()]]
    ], 'api.user.status');
    $router->put('/switch', [UserController::class, 'switch'], [
        [ValidationMiddleware::class, 'handle', ['rules' => SwitchRequest::rules()]]
    ], 'api.user.switch');
    $router->delete('/unsubscribe', [UserController::class, 'unsubscribe'], [
        [CsrfMiddleware::class, 'handle'],
        [ValidationMiddleware::class, 'handle', ['rules' => UnsubscribeRequest::rules()]]
    ], 'api.user.unsubscribe');             
    $router->delete('/delete', [UserController::class, 'delete'], [
        [AuthMiddleware::class, 'handle', ['role' => ['admin']]],  
        [CsrfMiddleware::class, 'handle'],
        [ValidationMiddleware::class, 'handle', ['rules' => DeleteRequest::rules()]]
    ], 'api.user.delete');
},
// Add all group middlewares here
[
    [RateLimitMiddleware::class, 'handle', ['scope' => 'api', 'userLimit' => 100, 'anonLimit' => 20]],
]);


// -------------------------------------------------
// NOTIFICATION ROUTES
// -------------------------------------------------

$router->group('/api/notification', function ($router) {
    $router->get('', [NotificationController::class, 'fetchById'], [
        [AuthMiddleware::class, 'handle', ['role' => ['admin']]]
    ], 'api.notification.id');
    $router->get('/all/count', [NotificationController::class, 'countAll'], [
        [AuthMiddleware::class, 'handle', ['role' => ['admin']]]
    ], 'api.notification.all.count');
    $router->get('/user/count', [NotificationController::class, 'countAllById'], [
        [AuthMiddleware::class, 'handle']
    ], 'api.notification.user.count');
    $router->get('/unread/count', [NotificationController::class, 'countUnreadById'], [
        [AuthMiddleware::class, 'handle']
    ], 'api.notification.unread.count');
    $router->get('/unread', [NotificationController::class, 'getUnread'], [
        [AuthMiddleware::class, 'handle']
    ], 'api.notification.unread');
    $router->post('', [NotificationController::class, 'create']);
    $router->put('/mark/read', [NotificationController::class, 'markAsRead'], [
        [AuthMiddleware::class, 'handle'], 
        [CsrfMiddleware::class, 'handle'],
    ], 'api.notification.mark.read');
},
// Add all group middlewares here
[
    [RateLimitMiddleware::class, 'handle', ['scope' => 'api', 'userLimit' => 100, 'anonLimit' => 20]],
]);


// -------------------------------------------------
// CATEGORY ROUTES
// -------------------------------------------------

$router->group('/api/category', function ($router) {
    $router->get('', [CategoryController::class, 'all'], [], 'api.category.all');
    $router->get('/count', [CategoryController::class, 'count'], [
        [AuthMiddleware::class, 'handle', ['role' => ['admin']]],
    ], 'api.category.count');
    $router->post('', [CategoryController::class, 'create'], [
        [AuthMiddleware::class, 'handle', ['role' => ['admin']]],
        [ValidationMiddleware::class, 'handle', ['rules' => CreateCategoryRequest::rules()]],
    ], 'api.category.create');
    $router->put('', [CategoryController::class, 'update'], [
        [AuthMiddleware::class, 'handle', ['role' => ['admin']]], 
        [CsrfMiddleware::class, 'handle'],
        [ValidationMiddleware::class, 'handle', ['rules' => UpdateCategoryRequest::rules()]],
    ], 'api.category.update');
    $router->delete('', [CategoryController::class, 'delete'], [
        [AuthMiddleware::class, 'handle', ['role' => ['admin']]], 
        [CsrfMiddleware::class, 'handle'],
        [ValidationMiddleware::class, 'handle', ['rules' => DeleteCategoryRequest::rules()]],
    ], 'api.category.delete');
},
// Add all group middlewares here
[
    [RateLimitMiddleware::class, 'handle', ['scope' => 'api', 'userLimit' => 100, 'anonLimit' => 20]],
]);


// -------------------------------------------------
// BLOG ROUTES
// -------------------------------------------------

$router->group('/api/blog', function ($router) {
    $router->get('', [BlogController::class, 'findOne'], [
        [ValidationMiddleware::class, 'handle', ['rules' => FindOneBlogRequest::rules()]],
    ], 'api.blog.find');
    $router->get('/list/status', [BlogController::class, 'findByStatus'], [
        [ValidationMiddleware::class, 'handle', ['rules' => FindByBlogStatusRequest::rules()]],
    ], 'api.blog.list.status');
    $router->get('/list/user', [BlogController::class, 'findByUser'], [
        [AuthMiddleware::class, 'handle', ['role' => ['admin','worker']]],
        [ValidationMiddleware::class, 'handle', ['rules' => FindByBlogUserRequest::rules()]],
    ], 'api.blog.list.user');
    $router->post('', [BlogController::class, 'createBlog'], [
        [AuthMiddleware::class, 'handle', ['role' => ['admin','worker']]],
        [ValidationMiddleware::class, 'handle', ['rules' => CreateBlogRequest::rules()]],
    ], 'api.blog.create');
    $router->put('/details', [BlogController::class, 'updateDetails'], [
        [AuthMiddleware::class, 'handle', ['role' => ['admin','worker']]], 
        [CsrfMiddleware::class, 'handle'],
        [ValidationMiddleware::class, 'handle', ['rules' => UpdateBlogDetailsRequest::rules()]],
    ], 'api.blog.details');
    $router->put('/banner', [BlogController::class, 'updateBanner'], [ 
        [AuthMiddleware::class, 'handle', ['role' => ['admin','worker']]], 
        [CsrfMiddleware::class, 'handle'],
        [ValidationMiddleware::class, 'handle', ['rules' => UpdateBannerRequest::rules()]],
    ], 'api.blog.banner');
    $router->put('/status', [BlogController::class, 'updateStatus'], [
        [AuthMiddleware::class, 'handle', ['role' => ['admin','worker']]], 
        [CsrfMiddleware::class, 'handle'],
        [ValidationMiddleware::class, 'handle', ['rules' => UpdateBlogStatusRequest::rules()]],
    ], 'api.blog.status');
    $router->put('/stat', [BlogController::class, 'updateCounter'], [
        // [AuthMiddleware::class, 'handle', ['role' => ['admin','worker']]], 
        // [CsrfMiddleware::class, 'handle'],
        [ValidationMiddleware::class, 'handle', ['rules' => UpdateCounterRequest::rules()]],
    ], 'api.blog.stat');
    $router->delete('', [BlogController::class, 'deleteBlog'], [
        [AuthMiddleware::class, 'handle', ['role' => ['admin','worker']]], 
        [CsrfMiddleware::class, 'handle'],
        [ValidationMiddleware::class, 'handle', ['rules' => DeleteBlogRequest::rules()]],
    ], 'api.blog.delete');
},
// Add all group middlewares here
[
    [RateLimitMiddleware::class, 'handle', ['scope' => 'api', 'userLimit' => 100, 'anonLimit' => 20]],
]);


// -------------------------------------------------
// WALLET ROUTES
// -------------------------------------------------

$router->group('/api/payment', function ($router) {   
    $router->get('/reference', [WalletController::class, 'getByReference'], [
        [ValidationMiddleware::class, 'handle', ['rules' => GetPaymentByReferenceRequest::rules()]],
    ], 'api.payment.reference');
    $router->get('/user', [WalletController::class, 'getPaymentsByUser'], [
        [AuthMiddleware::class, 'handle'],
        [ValidationMiddleware::class, 'handle', ['rules' => GetPaymentsByUserRequest::rules()]],
    ], 'api.payment.user');
    $router->get('/type', [WalletController::class, 'getPaymentsByType'], [
        [AuthMiddleware::class, 'handle', ['role' => ['admin']]],
        [ValidationMiddleware::class, 'handle', ['rules' => GetPaymentsByTypeRequest::rules()]],
    ], 'api.payment.type');
    $router->get('/status', [WalletController::class, 'getPaymentsByStatus'], [
        [AuthMiddleware::class, 'handle', ['role' => ['admin']]],
        [ValidationMiddleware::class, 'handle', ['rules' => GetPaymentsByStatusRequest::rules()]],
    ], 'api.payment.status');
    $router->get('/channel', [WalletController::class, 'getPaymentsByChannel'], [
        [AuthMiddleware::class, 'handle', ['role' => ['admin','worker']]],
        [ValidationMiddleware::class, 'handle', ['rules' => GetPaymentsByChannelRequest::rules()]],
    ], 'api.payment.channel');
    $router->get('/payouts/status', [WalletController::class, 'getPayoutsByStatus'], [
        [AuthMiddleware::class, 'handle', ['role' => ['admin']]],
        [ValidationMiddleware::class, 'handle', ['rules' => GetPayoutsByStatusRequest::rules()]],
    ], 'api.payment.payouts.status');
    $router->get('/summary', [WalletController::class, 'getPaymentSummary'], [
        [AuthMiddleware::class, 'handle', ['role' => ['admin']]],
        [ValidationMiddleware::class, 'handle', ['rules' => GetPaymentSummaryRequest::rules()]],
    ], 'api.payment.summary');
    $router->post('/create', [WalletController::class, 'createPayment'], [
        [AuthMiddleware::class, 'handle'],
        [ValidationMiddleware::class, 'handle', ['rules' => CreatePaymentRequest::rules()]],
    ], 'api.payment.create');
    $router->post('/verify/auto', [WalletController::class, 'verifyPaymentAuto'], [
        [ValidationMiddleware::class, 'handle', ['rules' => VerifyPaymentAutoRequest::rules()]],
    ], 'api.payment.verify.auto');
    $router->post('/verify/manual', [WalletController::class, 'verifyPaymentManual'], [
        [ValidationMiddleware::class, 'handle', ['rules' => VerifyPaymentManualRequest::rules()]],
    ], 'api.payment.verify.manual');
    $router->post('/withdraw', [WalletController::class, 'requestFunds'], [
        [AuthMiddleware::class, 'handle'],
        [ValidationMiddleware::class, 'handle', ['rules' => RequestFundsRequest::rules()]],
    ], 'api.payment.withdraw');
    $router->post('/transfer/single', [WalletController::class, 'singleTransfer'], [
        [AuthMiddleware::class, 'handle', ['role' => ['admin']]],
        [ValidationMiddleware::class, 'handle', ['rules' => SingleTransferRequest::rules()]],
    ], 'api.payment.transfer.single');
    $router->post('/transfer/bulk', [WalletController::class, 'bulkTransfer'], [
        [AuthMiddleware::class, 'handle', ['role' => ['admin']]],
        [ValidationMiddleware::class, 'handle', ['rules' => BulkTransferRequest::rules()]],
    ], 'api.payment.transfer.bulk');
    $router->put('/details/update', [WalletController::class, 'updateDetails'], [
        [AuthMiddleware::class, 'handle'], 
        [CsrfMiddleware::class, 'handle'],
        [ValidationMiddleware::class, 'handle', ['rules' => UpdatePaymentDetailsRequest::rules()]],
    ], 'api.payment.details.update');
},
// Add all group middlewares here
[
    [RateLimitMiddleware::class, 'handle', ['scope' => 'api', 'userLimit' => 100, 'anonLimit' => 20]],
]);


// -------------------------------------------------
// MAIL ROUTES
// -------------------------------------------------

$router->group('/api/mail', function ($router) {
    $router->get('/inbox/count', [MailController::class, 'countInbox'], [
        [AuthMiddleware::class, 'handle'],
    ], 'api.mail.inbox.count');
    $router->get('/outbox/count', [MailController::class, 'countOutbox'], [
        [AuthMiddleware::class, 'handle'],
    ], 'api.mail.outbox.count');
    $router->get('/inbox', [MailController::class, 'getInbox'], [
        [AuthMiddleware::class, 'handle'],
        [ValidationMiddleware::class, 'handle', ['rules' => GetInboxRequest::rules()]],
    ], 'api.mail.inbox');
    $router->get('/outbox', [MailController::class, 'getOutbox'], [
        [AuthMiddleware::class, 'handle'],
        [ValidationMiddleware::class, 'handle', ['rules' => GetOutboxRequest::rules()]],
    ], 'api.mail.outbox');
    $router->get('', [MailController::class, 'getMail'], [
        [ValidationMiddleware::class, 'handle', ['rules' => GetMailRequest::rules()]],
    ], 'api.mail.find');
    $router->post('/send', [MailController::class, 'sendBulk'], [
        [AuthMiddleware::class, 'handle', ['role' => ['admin']]],
    ], 'api.mail.send');
    $router->post('/subscribe', [MailController::class, 'subscribeMail'], [
        [ValidationMiddleware::class, 'handle', ['rules' => SubscribeMailRequest::rules()]],
    ], 'api.mail.subscribe');
    $router->delete('', [MailController::class, 'deleteMail'], [
        [AuthMiddleware::class, 'handle', ['role' => ['admin']]], 
        [CsrfMiddleware::class, 'handle'],
        [ValidationMiddleware::class, 'handle', ['rules' => DeleteMailRequest::rules()]],
    ], 'api.mail.delete');
},
// Add all group middlewares here
[
    [RateLimitMiddleware::class, 'handle', ['scope' => 'api', 'userLimit' => 100, 'anonLimit' => 20]],
]);


// -------------------------------------------------
// TASK ROUTES
// -------------------------------------------------

$router->group('/api/task', function ($router) {
    $router->get('', [TaskController::class, 'findOne'], [
        [AuthMiddleware::class, 'handle'],
        [ValidationMiddleware::class, 'handle', ['rules' => FindOneTaskRequest::rules()]],
    ], 'api.task.find');
    $router->get('/load', [TaskController::class, 'loadTask'], [
        [AuthMiddleware::class, 'handle'],
        [ValidationMiddleware::class, 'handle', ['rules' => LoadTaskRequest::rules()]],
    ], 'api.task.load');
    $router->get('/list/status', [TaskController::class, 'findByStatus'], [
        [AuthMiddleware::class, 'handle'],
        [ValidationMiddleware::class, 'handle', ['rules' => FindByTaskStatusRequest::rules()]],
    ], 'api.task.list.status');
    $router->get('/attempt', [TaskController::class, 'getAttempt'], [
        [AuthMiddleware::class, 'handle', ['role' => ['admin','worker']]],
        [ValidationMiddleware::class, 'handle', ['rules' => GetAttemptRequest::rules()]],
    ], 'api.task.attempt.get');
    $router->get('/description', [TaskController::class, 'getDescription'], [
        [AuthMiddleware::class, 'handle'],
        [ValidationMiddleware::class, 'handle', ['rules' => GetDescriptionRequest::rules()]],
    ], 'api.task.description');
    $router->post('', [TaskController::class, 'createTask'], [
        [AuthMiddleware::class, 'handle', ['role' => ['admin','worker']]],
        [ValidationMiddleware::class, 'handle', ['rules' => CreateTaskRequest::rules()]],
    ], 'api.task.create');
    $router->post('/attempt', [TaskController::class, 'attemptTask'], [
        [AuthMiddleware::class, 'handle'],
        [ValidationMiddleware::class, 'handle', ['rules' => AttemptTaskRequest::rules()]],
    ], 'api.task.attempt.make');
    $router->put('/details', [TaskController::class, 'updateDetails'], [
        [AuthMiddleware::class, 'handle', ['role' => ['admin','worker']]],
        [ValidationMiddleware::class, 'handle', ['rules' => UpdateTaskDetailsRequest::rules()]],
    ], 'api.task.details');
    $router->put('/status', [TaskController::class, 'updateStatus'], [
        [AuthMiddleware::class, 'handle', ['role' => ['admin','worker']]],
        [ValidationMiddleware::class, 'handle', ['rules' => UpdateTaskStatusRequest::rules()]],
    ], 'api.task.status');
    $router->put('/status/all', [TaskController::class, 'updateAll'], [
        [AuthMiddleware::class, 'handle'],
        [ValidationMiddleware::class, 'handle', ['rules' => UpdateAllTaskRequest::rules()]],
    ], 'api.task.status.all');
    $router->put('/finalize', [TaskController::class, 'finalizeAttempt'], [
        [AuthMiddleware::class, 'handle', ['role' => ['admin','worker']]],
        [ValidationMiddleware::class, 'handle', ['rules' => FinalizeAttemptRequest::rules()]],
    ], 'api.task.finalize');
    $router->delete('', [TaskController::class, 'deleteTask'], [
        [AuthMiddleware::class, 'handle', ['role' => ['admin','worker']]], 
        [CsrfMiddleware::class, 'handle'],
        [ValidationMiddleware::class, 'handle', ['rules' => DeleteTaskRequest::rules()]],
    ], 'api.task.delete');
},
// Add all group middlewares here
[
    [RateLimitMiddleware::class, 'handle', ['scope' => 'api', 'userLimit' => 100, 'anonLimit' => 20]],
]);


