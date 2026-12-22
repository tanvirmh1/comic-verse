<?php
// config/config.php
define('BASE_URL', '/comicverse-publisher/');
define('APP_NAME', 'ComicVerse');

define('DB_HOST', 'localhost');
define('DB_NAME', 'comicverse');
define('DB_USER', 'root');
define('DB_PASS', 'admin123');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function redirect($path) {
    header("Location: " . BASE_URL . ltrim($path, '/'));
    exit;
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}


function current_user() {
    return [
        'id'    => $_SESSION['user_id']    ?? null,
        'email' => $_SESSION['user_email'] ?? null,
        'role'  => $_SESSION['user_role']  ?? null,
    ];
}

function require_login() {
    if (!is_logged_in()) redirect('login');
}

function require_role($role) {
    require_login();
    if (($_SESSION['user_role'] ?? '') !== $role) redirect('login');
}

function e($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}