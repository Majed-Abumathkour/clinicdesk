<?php

use core\Auth;

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config/config.php';

$databaseConfigPath = __DIR__ . '/config/database.php';
if (!is_file($databaseConfigPath)) {
    http_response_code(500);
    echo 'Missing config/database.php. Copy config/database.example.php to config/database.php and update the database settings.';
    exit;
}

require_once $databaseConfigPath;
require_once __DIR__ . '/core/helpers.php';
require_once __DIR__ . '/core/Database.php';
require_once __DIR__ . '/core/Auth.php';
require_once __DIR__ . '/core/CSRF.php';
require_once __DIR__ . '/core/Paginator.php';

spl_autoload_register(static function (string $class): void {
    $prefixMap = [
        'models\\' => __DIR__ . '/models/',
        'controllers\\' => __DIR__ . '/controllers/',
        'core\\' => __DIR__ . '/core/',
    ];

    foreach ($prefixMap as $prefix => $baseDir) {
        if (str_starts_with($class, $prefix)) {
            $relative = substr($class, strlen($prefix));
            $file = $baseDir . str_replace('\\', '/', $relative) . '.php';
            if (is_file($file)) {
                require_once $file;
            }
            return;
        }
    }
});

$page = $_GET['page'] ?? (Auth::check() ? 'dashboard' : 'auth');
$action = $_GET['action'] ?? ($page === 'auth' ? 'login' : 'index');

$routes = [
    'auth' => [
        'controller' => 'controllers\\AuthController',
        'actions' => ['login', 'logout'],
    ],
    'dashboard' => [
        'controller' => 'controllers\\DashboardController',
        'actions' => ['index'],
    ],
    'users' => [
        'controller' => 'controllers\\UserController',
        'actions' => ['index', 'create', 'store', 'edit', 'update', 'toggle', 'changePassword', 'profile', 'updateProfile'],
    ],
    'doctors' => [
        'controller' => 'controllers\\DoctorController',
        'actions' => ['index', 'create', 'store', 'edit', 'update', 'specializations', 'addSpecialization', 'deleteSpecialization'],
    ],
    'appointments' => [
        'controller' => 'controllers\\AppointmentController',
        'actions' => ['index', 'create', 'store', 'updateStatus', 'cancel', 'show'],
    ],
    'prescriptions' => [
        'controller' => 'controllers\\PrescriptionController',
        'actions' => ['index', 'create', 'store', 'download'],
    ],
    'reports' => [
        'controller' => 'controllers\\ReportController',
        'actions' => ['index'],
    ],
];

if (!isset($routes[$page])) {
    http_response_code(404);
    require __DIR__ . '/views/errors/404.php';
    exit;
}

$route = $routes[$page];
if (!in_array($action, $route['actions'], true)) {
    http_response_code(404);
    require __DIR__ . '/views/errors/404.php';
    exit;
}

$controllerClass = $route['controller'];
$method = $action . 'Action';

if (!class_exists($controllerClass)) {
    http_response_code(500);
    echo 'Controller class not found.';
    exit;
}

$controller = new $controllerClass();
if (!method_exists($controller, $method)) {
    http_response_code(404);
    require __DIR__ . '/views/errors/404.php';
    exit;
}

$controller->{$method}();

