<?php
// -------------------------------------------------
// Base Path
// -------------------------------------------------
define('BASE_PATH', dirname(__DIR__));

// -------------------------------------------------
// Import Necessary Classes
// -------------------------------------------------
use App\Support\CacheManager;
use App\Support\TimeManager;
use App\Support\NumberManager;
use App\Models\Blog;

// -------------------------------------------------
// Autoload Classes
// -------------------------------------------------
require_once BASE_PATH . '/bootstrap.php';

// -------------------------------------------------
// Initialize Managers And Models
// -------------------------------------------------
$cacheManager  = $app->container()->get(CacheManager::class);
$timeManager   = $app->container()->get(TimeManager::class);
$numberManager = $app->container()->get(NumberManager::class);
$blogModel     = $app->container()->get(Blog::class); 

// Get status and page ID from URL
$status = isset($_GET['status']) ? (string)$_GET['status'] : "Active";
$page   = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;

// -------------------------------------------------
// Default Footer Blogs
// -------------------------------------------------
define('DEFAULT_FOOTER_BLOGS', 6);

// List Footer Blogs
$footerBlogs = $blogModel->findByStatus($status, $page, DEFAULT_FOOTER_BLOGS);

// ---------------------------------------------------------
// Automatically Detect Environment (Development/Production)
// ---------------------------------------------------------
$isDevelopment = in_array($_SERVER['HTTP_HOST'], ['localhost', '127.0.0.1']);

// -------------------------------------------------
// Set Timezone
// -------------------------------------------------
date_default_timezone_set('Africa/Lagos');

// -------------------------------------------------
// Import Anything Else
// -------------------------------------------------