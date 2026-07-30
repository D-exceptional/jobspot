<?php

    declare(strict_types=1);

    /**
     * ----------------------------------------
     *  Global Configuration & Error Handling
     * ----------------------------------------
     */
    define('BASE_PATH', dirname(__DIR__));

    // Enable full error reporting (for local development)
    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
    error_reporting(E_ALL);

    // Log all errors to a file at project root
    ini_set('log_errors', '1');
    ini_set('error_log', BASE_PATH . '/storage/logs/router-error.log');

    /**
     * ----------------------------------------
     *  Autoload & Boot
     * ----------------------------------------
     */
    require_once BASE_PATH . '/bootstrap.php';

    /**
     * ----------------------------------------
     *  Load Necessary Services & Tools
     * ----------------------------------------
     */
    use App\Routing\Router;
    use App\Http\Request;
    use App\Http\Response;
    use App\Exceptions\MiddlewareException;
    use App\Exceptions\ValidationException;
    use App\Exceptions\RouteNotFoundException;

    /**
     * -------------------------------------------------------
     *  Router Initialization
     *  Load The Router From The Container (NOT new Router())
     * --------------------------------------------------------
     */
    $router = $app->container()->get(Router::class);

    /**
     * -------------------------------------------------------------
     *  Load API Routes (must come after router is created, from cache file)
     * -------------------------------------------------------------
     */
    $routeCache = BASE_PATH . '/storage/cache/route/routes.php';

    if (file_exists($routeCache)) {

        $router->setRoutes(
            require $routeCache
        );

    } else {

        $routeFiles = config('router.collections', ['web', 'api']);

        foreach ($routeFiles as $file) {

            $path = BASE_PATH . "/routes/{$file}.php";

            if (file_exists($path)) {

                require $path;

            }

        }
    }

    /**
     * ------------------------------------------------------------
     *  Bootstrap Request Object
     * ------------------------------------------------------------
     */
    $request = $app->container()->get(Request::class);

    /**
     * ----------------------------------------
     *  Initialize Response Handler
     * ----------------------------------------
     */
    $response = $app->container()->get(Response::class);

    /**
     * ------------------------------------------------------------
     *  Dispatch The Request And Handle Exceptions Globally Here
     * ------------------------------------------------------------
     */
    try {
        $router->dispatch($request);
    } 
    catch (MiddlewareException $e) {
        if ($e->action === 'redirect' && $e->redirect) {
            header('Location: ' . $e->redirect);
        } else {
            $response->error($e->getMessage(), $e->status, null);
        }
    } 
    catch (ValidationException $e) {
        $response->error($e->getMessage(), $e->status, $e->errors ? $e->errors : null);
    }
    catch (RouteNotFoundException $e) {
        $response->error($e->getMessage(), 404, null);
    } catch (\Throwable $e) {
        $response->error($e->getMessage(), 500, [
            'message' => $e->getMessage(),
            'file'    => $e->getFile(),
            'line'    => $e->getLine(),
            'trace'   => $e->getTraceAsString(),
        ]);
    }

    exit;
