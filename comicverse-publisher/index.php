<?php
require_once __DIR__ . '/config.php';

// Strip base path from URI so routes look like "publisher/series"
$uri  = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$base = trim(BASE_URL, '/');
if ($base && strpos($uri, $base) === 0) {
    $uri = trim(substr($uri, strlen($base)), '/');
}
if ($uri === '') $uri = 'login';

$method = $_SERVER['REQUEST_METHOD'];
$route  = "$method $uri";

switch ($route) {

    // ---- Auth ----
    case 'GET login':
        require 'app/Controllers/AuthController.php';
        (new AuthController)->showLogin();
        break;

    case 'POST login':
        require 'app/Controllers/AuthController.php';
        (new AuthController)->login();
        break;

    case 'GET logout':
        require 'app/Controllers/AuthController.php';
        (new AuthController)->logout();
        break;

    // ---- Dashboard ----
    case 'GET publisher/dashboard':
        require 'app/Controllers/DashboardController.php';
        (new DashboardController)->index();
        break;

    // ---- Series ----
    case 'GET publisher/series':
        require 'app/Controllers/SeriesController.php';
        (new SeriesController)->index();
        break;

    case 'POST publisher/series/store':
        require 'app/Controllers/SeriesController.php';
        (new SeriesController)->store();
        break;

    case 'POST publisher/series/update':
        require 'app/Controllers/SeriesController.php';
        (new SeriesController)->update();
        break;

    case 'POST publisher/series/delete':
        require 'app/Controllers/SeriesController.php';
        (new SeriesController)->destroy();
        break;

    // ---- Fallback ----
    default:
        http_response_code(404);
        echo "<h2 style='color:#fff;background:#12101c;padding:40px;font-family:sans-serif'>404 — Page not found</h2>";
        break;
}