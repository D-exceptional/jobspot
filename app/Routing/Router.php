<?php
namespace App\Routing;

use App\Core\Container;
use App\Http\Request;
use App\Exceptions\MiddlewareException;
use App\Exceptions\RouteNotFoundException;

class Router
{
    protected Container $container;

   /**
     * Registered route collections.
     *
     * Structure:
     *
     * [
     *      'web' => [
     *          'static' => [],
     *          'dynamic' => []
     *      ],
     *
     *      'api' => [
     *          'static' => [],
     *          'dynamic' => []
     *      ],
     *
     * ]
     */
    protected array $collections = [];

    /**
     * Current active collection.
     */
    protected string $activeCollection = 'web';

    protected string $groupPrefix = '';
    protected array $groupMiddlewares = [];

    public function __construct(Container $container)
    {
        $this->container = $container;
    }

    /**
     * Initialize a route collection if it doesn't exist.
     */
    private function initializeCollection(string $name): void
    {
        if (!isset($this->collections[$name])) {

            $this->collections[$name] = [
                'static' => [],
                'dynamic' => []
            ];
        }
    }

    /**
     * Register routes into a collection.
     */
    public function collection(
        string $name,
        callable $callback
    ): void
    {
        $previous = $this->activeCollection;

        $this->initializeCollection($name);

        $this->activeCollection = $name;

        $callback($this);

        $this->activeCollection = $previous;
    }

    /**
     * Shortcut methods for common route collections.
     */
    public function web(callable $callback): void
    {
        $this->collection('web', $callback);
    }

    public function api(callable $callback): void
    {
        $this->collection('api', $callback);
    }

    // =========================================
    // GET ALL REGISTERED ROUTES
    // =========================================
    public function getRoutes(): array
    {
        return $this->collections;
    }

    // =========================================
    // SET ROUTES
    // =========================================
    public function setRoutes(
        array $routes
    ): void {

        $this->collections = $routes;
    }

    // =========================================================
    // EXTRACT GROUP NAME FROM PATH FOR DYNAMIC ROUTE GROUPING
    // =========================================================
    private function extractGroup(
        string $path
    ): string {

        $segments = explode('/', trim($path, '/'));

        if (isset($segments[0]) &&
            in_array($segments[0], ['api', 'admin'])) {

            return $segments[1] ?? 'root';
        }

        return $segments[0] ?? 'root';
    }

    /**
     * Determine which route collection should handle the request.
     */
    private function resolveCollection(
        string $uri
    ): string {

        $segments = explode('/', trim($uri, '/'));

        $firstSegment = $segments[0] ?? '';

        $collection = in_array($firstSegment, ['api', 'admin']) ? $firstSegment : 'web';

        return $collection;

        /*return match ($firstSegment) {

            'api' => 'api',

            'web' => 'web',

            default => 'web'
        };*/
    }

    // =========================================
    // REGISTER A ROUTE
    // =========================================
    public function add(
        string $method, 
        string $path, 
        string $controller, 
        string $action, 
        array $middlewares = []
    ): void {

        $fullPath = rtrim($this->groupPrefix . '/' . ltrim($path, '/'), '/');
        $fullPath = $fullPath ?: '/';

        $middlewares = array_merge($this->groupMiddlewares, $middlewares);

        $route = [
            'method'      => strtoupper($method),
            'path'        => $fullPath,
            'controller'  => $controller,
            'action'      => $action,
            'middlewares' => $middlewares
        ];

        $method = strtoupper($method);

        $this->initializeCollection(
            $this->activeCollection
        );

        // Detect dynamic route
        if (preg_match('/\{[\w]+\}/', $fullPath)) {

            $pattern = preg_replace_callback(
                '/\{([\w]+)\}/',
                function ($matches) {
                    return '(?P<' . $matches[1] . '>[^/]+)';
                },
                $fullPath
            );

            $pattern = "#^" . $pattern . "$#";

            $route['pattern'] = $pattern;

            $group = $this->extractGroup($fullPath);

            $this->collections[$this->activeCollection]['dynamic'][$method][$group][] = $route;

        } else {
            // Static route

            $this->collections[$this->activeCollection]['static'][$method][$fullPath] = $route;
        }
    }

    // =========================================
    // ROUTE GROUP (FOR CLEANER API DESIGN)
    // =========================================
    public function group(
        string $prefix, 
        callable $callback, 
        array $middlewares = []
    ): void {

        $previousPrefix      = $this->groupPrefix;
        $previousMiddlewares = $this->groupMiddlewares;

        $this->groupPrefix      = rtrim($previousPrefix . '/' . trim($prefix, '/'), '/');
        $this->groupMiddlewares = array_merge($previousMiddlewares, $middlewares);

        $callback($this); // Pass router instance

        $this->groupPrefix      = $previousPrefix;
        $this->groupMiddlewares = $previousMiddlewares;
    }

    // =========================================
    // REST GET METHOD
    // =========================================
    public function get(
        string $path, 
        array $handler, 
        array $middlewares = []
    ): void {

        $this->add('GET', $path, $handler[0], $handler[1], $middlewares);
    }

    // =========================================
    // REST POST METHOD
    // =========================================
    public function post(
        string $path, 
        array $handler, 
        array $middlewares = []
    ): void {

        $this->add('POST', $path, $handler[0], $handler[1], $middlewares);
    }

    // =========================================
    // REST PUT METHOD
    // =========================================
    public function put(
        string $path, 
        array $handler, 
        array $middlewares = []
    ): void {

        $this->add('PUT', $path, $handler[0], $handler[1], $middlewares);
    }

    // =========================================
    // REST DELETE METHOD
    // =========================================
    public function delete(
        string $path, 
        array $handler, 
        array $middlewares = []
    ): void {

        $this->add('DELETE', $path, $handler[0], $handler[1], $middlewares);
    }

    // =========================================
    // RUN ROUTE WITH MIDDLEWARE PIPELINE
    // =========================================
    private function runRoute(
        array $route, 
        array $params, 
        Request $request
    )
    {
        $controller = $this->container->get($route['controller']);
        $action     = $route['action'];

        // Attach route params to request object
        $request->setRouteParams($params);

        $middlewares = $route['middlewares'];

        $next = function ($request) use ($controller, $action) {
            return $controller->{$action}($request);
        };

        foreach (array_reverse($middlewares) as $middlewareDef) {

            $next = function ($request) use ($middlewareDef, $next) {

                [$class, $method, $config] = array_pad($middlewareDef, 3, []);

                $middleware = $this->container->get($class);

                return $middleware->{$method}(
                    $request,
                    $next,
                    $config
                );
            };
        }

        return $next($request);
    }

    // =========================================
    // DISPATCH INCOMING REQUEST
    // =========================================
    public function dispatch(Request $request)
    {
        $uri    = $request->uri();
        $method = $request->method();

        $collection = $this->resolveCollection(
            $uri
        );

        $this->initializeCollection(
            $collection
        );

        $routes = $this->collections[$collection];

        // -------------------------------
        // STATIC ROUTE LOOKUP
        // -------------------------------
        if (isset($routes['static'][$method][$uri])) {

            $route = $routes['static'][$method][$uri];

            return $this->runRoute($route, [], $request);
        }

        // -------------------------------
        // DYNAMIC ROUTES
        // -------------------------------
        $group = $this->extractGroup($uri);

        $dynamicRoutes = $routes['dynamic'][$method][$group] ?? [];

        foreach ($dynamicRoutes as $route) {

            $matches = [];

            if (isset($route['pattern']) &&
                preg_match($route['pattern'], $uri, $matches)) {

                $params = array_filter(
                    $matches,
                    'is_string',
                    ARRAY_FILTER_USE_KEY
                );

                return $this->runRoute($route, $params, $request);
            }
        }

        $this->logError("Route not found: $uri");

        throw new RouteNotFoundException("Route not found: $uri");
    }

    // =========================================
    // LOG ERROR MESSAGES
    // =========================================
    private function logError(
        string $message
    ): void {
        
        $logFile   = dirname(__DIR__, 2) . '/storage/logs/router-error.log';
        $timestamp = date('Y-m-d H:i:s');
        $entry     = "[{$timestamp}] {$message}\n";
        
        error_log($entry, 3, $logFile);
    }
}
