<?php

declare(strict_types=1);

use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Core\Database;
use App\Core\Env;
use App\Core\Router;
use App\Core\Security;
use App\Core\Session;

define('BASE_PATH', dirname(__DIR__));

// Simple PSR-4 autoloader for App\ namespace
spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $file = BASE_PATH . '/app/' . str_replace('\\', '/', $relativeClass) . '.php';

    if (is_file($file)) {
        require_once $file;
    }
});

// Load environment variables
Env::load(BASE_PATH . '/.env');

/** @var array $config */
$config = require BASE_PATH . '/app/Config/config.php';

// Configure error display based on APP_DEBUG
if ($config['app']['debug']) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(E_ALL & ~E_DEPRECATED & ~E_STRICT);
}

// Security response headers (covers Nginx and PHP built-in server as well as Apache)
header_remove('X-Powered-By');
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Permissions-Policy: geolocation=(), microphone=(), camera=()');

// Start secure session & initialize CSRF token
Session::start($config['session']);
Security::getCsrfToken();

// Initialize PostgreSQL PDO connection
Database::init($config['db']);

// Register routes
$router = new Router();

$router->get('/', [AuthController::class, 'showLogin']);
$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/register', [AuthController::class, 'showRegister']);
$router->post('/register', [AuthController::class, 'register']);
$router->get('/verify', [AuthController::class, 'verify']);
$router->post('/logout', [AuthController::class, 'logout']);

$router->get('/dashboard', [DashboardController::class, 'index']);
$router->get('/admin/dashboard', [DashboardController::class, 'admin']);
$router->get('/user/dashboard', [DashboardController::class, 'user']);

// Dispatch request
$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
