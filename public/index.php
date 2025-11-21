<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/config/env.php';
load_env(__DIR__ . '/../.env');
require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\ExceptionHandler;
use App\Core\ResponseFormatter;
use App\Config\Database;
use App\Repositories\UserRepository;
use App\Repositories\ProductRepository;
use App\Repositories\SupplierRepository;
use App\Repositories\InventoryRepository;
use App\Services\AuthService;
use App\Services\UserService;
use App\Services\ProductService;
use App\Services\SupplierService;
use App\Services\InventoryService;
use App\Controllers\AuthController;
use App\Controllers\UserController;
use App\Controllers\ProductController;
use App\Controllers\SupplierController;
use App\Controllers\InventoryController;
use App\Core\Middleware\AuthMiddleware;
use App\Core\Middleware\RoleMiddleware;

// ERROR HANDLING 
// Set global handler for exceptions
set_exception_handler([ExceptionHandler::class, 'handle']);
// Convert PHP errors into exceptions
set_error_handler(fn($errno, $errstr, $errfile, $errline) =>
    throw new ErrorException($errstr, $errno, 0, $errfile, $errline)
);

// DEPENDENCIES 
// Get PDO instance
$pdo = Database::getInstance();

// Create repositories for each model
$userRepo = new UserRepository($pdo);
$productRepo = new ProductRepository($pdo);
$supplierRepo = new SupplierRepository($pdo);
$inventoryRepo = new InventoryRepository($pdo);

// Create services using repositories
$authService = new AuthService($userRepo);
$userService = new UserService($userRepo);
$productService = new ProductService($productRepo);
$supplierService = new SupplierService($supplierRepo);
$inventoryService = new InventoryService($inventoryRepo);

// Create middleware instances
$authMiddleware = new AuthMiddleware($userRepo);
$roleMiddleware = new RoleMiddleware();

// Create controller instances with their services
$controllers = [
    'auth' => new AuthController($authService),
    'user' => new UserController($userService, $authService, $roleMiddleware),
    'product' => new ProductController($productService, $roleMiddleware),
    'supplier' => new SupplierController($supplierService, $roleMiddleware),
    'inventory' => new InventoryController($inventoryService, $roleMiddleware),
];

// REQUEST INFO 
$method = $_SERVER['REQUEST_METHOD'];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path = rtrim($uri, '/');

// LOAD ROUTES 
$routes = require __DIR__ . '/../app/routes/api.php';

// EXTRACT PARAMETERS FROM ROUTES 
function extractRouteParams(string $pattern, string $path): array
{
    // Get all {param} names from the route pattern
    preg_match_all('#\{([a-z_]+)\}#', $pattern, $paramMatches);
    $paramNames = $paramMatches[1] ?? [];

    // Convert route pattern into regex
    $regex = '#^' . preg_replace('#\{[a-z_]+\}#', '(\d+)', $pattern) . '$#';
    if (!preg_match($regex, $path, $matches)) return [];

    array_shift($matches); // Remove full match
    $params = array_combine($paramNames, $matches) ?: [];

    // Convert numeric params to integers
    foreach ($params as $key => $value) {
        if (is_string($value) && ctype_digit($value)) {
            $params[$key] = (int)$value;
        }
    }

    return $params;
}

// MATCH ROUTE & CALL HANDLER 
$matched = false;

foreach ($routes as $route) {
    [$rMethod, $rPath] = explode(' ', $route['route'], 2);
    if ($rMethod !== $method) continue;

    $routeParams = extractRouteParams($rPath, $path);
    if (empty($routeParams) && $rPath !== $path) continue;

    $matched = true;

    try {
        $authUser = null;

        // Check authentication if route needs it
        if ($route['auth']) {
            $authUser = $authMiddleware->handle();
            if (!$authUser) {
                ResponseFormatter::error("Unauthorized", 401);
            }

            // Check role if roles are defined
            if (!empty($route['roles'])) {
                $roleMiddleware->handle($authUser, $route['roles']);
            }
        }

        $params = array_values($routeParams);
        if ($route['auth']) $params[] = $authUser;

        // Call the route handler with parameters
        call_user_func_array($route['handler'], $params);

    } catch (\Throwable $e) {
        ExceptionHandler::handle($e);
    }

    break;
}

// FALLBACK IF NO ROUTE MATCH 
if (!$matched) {
    ResponseFormatter::error('Route not found', 404);
}

/*

This file is the main entry point of the app. It initializes dependencies, handles requests, and dispatches them to controllers.

HOW IT WORKS:
1. Load environment and autoload files.
2. Set global error and exception handling.
3. Create database connection and repositories for each model.
4. Create services using repositories for business logic.
5. Create controllers using services to handle HTTP requests.
6. Create middleware for auth and role checks.
7. Get request method and path.
8. Load routes and match the request to a route.
9. Extract parameters from route pattern.
10. Check authentication and role if needed.
11. Call the appropriate controller method with parameters.
12. If no route matches, return a 404 error.

OOP & SOLID PRINCIPLES USED:
- Dependency Injection: Services and controllers receive their dependencies via constructor.
- Single Responsibility: Each class handles only its own job (Repo, Service, Controller, Middleware).
- Open/Closed: New routes and services can be added without modifying existing code.
- Encapsulation: Logic for database, business rules, and routing is kept separate.
- Reusable Components: Middleware and services are modular and reusable.

This file ties everything together and ensures requests are handled cleanly, securely, and in a structured way.
*/
