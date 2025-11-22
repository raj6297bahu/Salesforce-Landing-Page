<?php

declare(strict_types=1);

session_start();

define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . '/app');

require APP_PATH . '/config/config.php';

// Simple PSR-4 autoloader for the App\\ namespace
spl_autoload_register(function ($class) {
    if (strpos($class, 'App\\') !== 0) {
        return;
    }
    $relative = str_replace('App\\', '', $class);
    $file = APP_PATH . '/' . str_replace('\\', '/', $relative) . '.php';
    if (file_exists($file)) {
        require $file;
    }
});

use App\Core\Router;
use App\Controllers\PublicController;
use App\Controllers\AdminController;
use App\Controllers\ServiceController;
use App\Controllers\SubmissionController;

$router = new Router();

$router->get('/', [PublicController::class, 'home']);
$router->get('/about', [PublicController::class, 'about']);
$router->get('/services', [PublicController::class, 'services']);
$router->get('/gallery', [PublicController::class, 'gallery']);
$router->get('/contact', [PublicController::class, 'contact']);
$router->post('/contact', [SubmissionController::class, 'submitContact']);
$router->get('/career', [PublicController::class, 'career']);
$router->post('/career', [SubmissionController::class, 'submitCareer']);

$router->get('/admin/login', [AdminController::class, 'login']);
$router->post('/admin/login', [AdminController::class, 'doLogin']);
$router->post('/admin/logout', [AdminController::class, 'logout']);
$router->get('/admin', [AdminController::class, 'dashboard']);

$router->get('/admin/services', [ServiceController::class, 'index']);
$router->get('/admin/services/create', [ServiceController::class, 'create']);
$router->post('/admin/services', [ServiceController::class, 'store']);
$router->get('/admin/services/edit', [ServiceController::class, 'edit']);
$router->post('/admin/services/update', [ServiceController::class, 'update']);
$router->post('/admin/services/delete', [ServiceController::class, 'destroy']);

$router->get('/admin/settings', [AdminController::class, 'settings']);
$router->post('/admin/settings', [AdminController::class, 'saveSettings']);

$router->get('/admin/submissions', [SubmissionController::class, 'index']);
$router->get('/admin/submissions/view', [SubmissionController::class, 'show']);

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';
$router->dispatch($_SERVER['REQUEST_METHOD'], rtrim($path, '/') ?: '/');
