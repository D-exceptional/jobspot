<?php
// -------------------------------------------------
// Base Path
// -------------------------------------------------
define('BASE_PATH', dirname(__DIR__, 2));

// -------------------------------------------------
// Import Necessary Classes
// -------------------------------------------------
use App\Contracts\SessionInterface;
use App\Support\BankManager;
use App\Support\CurrencyManager;
use App\Support\NumberManager;
use App\Support\CacheManager;
use App\Support\TimeManager;
use App\Models\User;
use App\Models\Notification;

// -------------------------------------------------
// Autoload Classes
// -------------------------------------------------
require_once BASE_PATH . '/bootstrap.php';

// -------------------------------------------------
// Initialize Managers And Models
// -------------------------------------------------
$bankManager       = $app->container()->get(BankManager::class);
$currencyManager   = $app->container()->get(CurrencyManager::class);
$numberManager     = $app->container()->get(NumberManager::class);
$cacheManager      = $app->container()->get(CacheManager::class);
$timeManager       = $app->container()->get(TimeManager::class);
$userModel         = $app->container()->get(User::class);
$notificationModel = $app->container()->get(Notification::class);

// -------------------------------------------------
// Store The Session Instance Globally
// -------------------------------------------------
$session = $app->container()->get(SessionInterface::class);

// ---------------------------------------------------------
// Automatically Detect Environment (Development/Production)
// ---------------------------------------------------------
$isDevelopment = in_array($_SERVER['HTTP_HOST'], ['localhost', '127.0.0.1']);

// ---------------------------------------------------------
// Automatcically Set Base URL
// ---------------------------------------------------------
$baseUrl = $isDevelopment ? 'http://localhost/projects/demos/jobspot' : '';

// -------------------------------------------------------------------
// Determine Auth Url From Current View
// -------------------------------------------------------------------
$authUrl = $baseUrl . '/login';

// -------------------------------------------------
// Validate Session
// -------------------------------------------------
$isLoggedIn = $session->validate(7200, 1800);
if ($isLoggedIn === true) {
    $user      = $session->user();
    $userId    = $user['id'];
    $email     = $user['email'];
    $fullName  = $user['name'];
    $role      = $user['role'];
    // Get profile
    $avatar  = $userModel->getProfile($userId);
    $profile = ($avatar === 'None') ? $baseUrl . '/assets/img/avatar.jpg' : $avatar;
} 
else{
    $session->redirect($authUrl);
}

// -------------------------------------------------
// Set Timezone
// -------------------------------------------------
date_default_timezone_set('Africa/Lagos');

// -------------------------------------------------
// Base Offset For Products
// -------------------------------------------------
define('PER_PAGE', 20);

// -------------------------------------------------
// Base Payout Table
// -------------------------------------------------
define('PAYOUT_WALLET', 'wallet_payout');

// -------------------------------------------------
// Base Payout Backup Table
// -------------------------------------------------
define('PAYOUT_BACKUP_WALLET', 'wallet_payout_backup');

// -------------------------------------------------
// Base Savings Table
// -------------------------------------------------
define('SAVINGS_WALLET', 'wallet_savings');

// -------------------------------------------------
// Base Withdrawals Table
// -------------------------------------------------
define('WITHDRAWAL_TABLE', 'withdrawals');

// -------------------------------------------------
// Import Anything Else
// -------------------------------------------------