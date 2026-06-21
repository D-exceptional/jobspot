<?php

/*
|--------------------------------------------
| Define base path
|--------------------------------------------
*/
define('BASE_PATH', dirname(__DIR__, 2));

/*
|--------------------------------------------
| Import router class
|--------------------------------------------
*/
use App\Routing\Router;

/*
|--------------------------------------------
| Autoload & boot
|--------------------------------------------
*/
require_once BASE_PATH . '/bootstrap.php';

/*
|--------------------------------------------
| Initialize router
|--------------------------------------------
*/
$router = $app->container()->get(Router::class);

/*
|--------------------------------------------
| Load all routes normally
|--------------------------------------------
*/
require_once BASE_PATH . '/routes/api.php';

/*
|--------------------------------------------
| Export compiled routes
|--------------------------------------------
*/
$routes = $router->getRoutes();

$cacheFile = BASE_PATH . '/storage/cache/route/routes.php';

if (!is_dir(dirname($cacheFile))) {
    mkdir(dirname($cacheFile), 0777, true);
}

file_put_contents(
    $cacheFile,
    "<?php return " . var_export($routes, true) . ";"
);

echo "Routes cached successfully\n";