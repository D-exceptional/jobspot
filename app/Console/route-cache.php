<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Base Path
|--------------------------------------------------------------------------
*/

define('BASE_PATH', dirname(__DIR__, 2));

/*
|--------------------------------------------------------------------------
| Imports
|--------------------------------------------------------------------------
*/

use App\Routing\Router;

/*
|--------------------------------------------------------------------------
| Bootstrap Framework
|--------------------------------------------------------------------------
*/

require_once BASE_PATH . '/bootstrap.php';

/*
|--------------------------------------------------------------------------
| Resolve Router
|--------------------------------------------------------------------------
*/

$router = $app->container()->get(Router::class);

/*
|--------------------------------------------------------------------------
| Load Route Collections
|--------------------------------------------------------------------------
*/

$routeCollections = config('router.collections', ['web', 'api']);

$totalCollections = 0;

foreach ($routeCollections as $collection) {

    $file = BASE_PATH . "/routes/{$collection}.php";

    if (!file_exists($file)) {

        echo "Skipping missing route file: {$collection}.php\n";

        continue;

    }

    require $file;

    $totalCollections++;

}

/*
|--------------------------------------------------------------------------
| Export Routes
|--------------------------------------------------------------------------
*/

$routes = $router->getRoutes();

$cacheDirectory = BASE_PATH . '/storage/cache/route';

$cacheFile = $cacheDirectory . '/routes.php';

if (!is_dir($cacheDirectory)) {

    mkdir($cacheDirectory, 0777, true);

}

file_put_contents(

    $cacheFile,

    "<?php\n\nreturn " .

    var_export($routes, true) .

    ";\n"

);

/*
|--------------------------------------------------------------------------
| Statistics
|--------------------------------------------------------------------------
*/

$totalRoutes = 0;

foreach ($routes as $collection => $routeSet) {

    $static = 0;
    $dynamic = 0;

    foreach ($routeSet['static'] ?? [] as $methodRoutes) {
        $static += count($methodRoutes);
    }

    foreach ($routeSet['dynamic'] ?? [] as $methodRoutes) {

        foreach ($methodRoutes as $group) {

            $dynamic += count($group);

        }

    }

    $count = $static + $dynamic;

    $totalRoutes += $count;

    echo sprintf(
        "%-10s : %d routes\n",
        strtoupper($collection),
        $count
    );

}

echo "----------------------------------------\n";

echo "Collections : {$totalCollections}\n";

echo "Total Routes: {$totalRoutes}\n";

echo "----------------------------------------\n";

echo "Route cache generated successfully.\n";

echo "Cache File : {$cacheFile}\n";