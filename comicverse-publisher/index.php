<?php
require __DIR__ . '/config/config.php';

spl_autoload_register(function ($class) {
    foreach (['Core', 'Models', 'Controllers'] as $folder) {
        $file = __DIR__ . "/app/$folder/$class.php";
        if (file_exists($file)) { require $file; return; }
    }
});

$router = new Router();

$router->get('login',    ['AuthController', 'showLogin']);
$router->post('login',   ['AuthController', 'login']);
$router->get('register', ['AuthController', 'showRegister']);
$router->post('register',['AuthController', 'register']);
$router->get('logout',   ['AuthController', 'logout']);

$router->get('publisher/dashboard',        ['DashboardController', 'index']);
$router->get('publisher/series',           ['SeriesController',    'index']);
$router->post('publisher/series/store',    ['SeriesController',    'store']);
$router->post('publisher/series/update',   ['SeriesController',    'update']);
$router->post('publisher/series/delete',   ['SeriesController',    'destroy']);
$router->get('publisher/chapters',         ['ChapterController',   'index']);
$router->post('publisher/chapters/delete', ['ChapterController',   'destroy']);
$router->get('publisher/upload',           ['UploadController',    'index']);
$router->post('publisher/upload/store',    ['UploadController',    'store']);
$router->get('publisher/analytics',        ['AnalyticsController', 'index']);
$router->get('publisher/comments',         ['CommentController',   'index']);
$router->post('publisher/comments/reply',  ['CommentController',   'reply']);
$router->get('admin',  ['AuthController', 'adminHome']);
$router->get('client', ['AuthController', 'clientHome']);

$router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);