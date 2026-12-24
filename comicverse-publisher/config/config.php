<?php
// config/config.php
// Detected from the folder name, so renaming the project folder won't break links
define('BASE_URL', rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/') . '/');
define('APP_NAME', 'ComicVerse');

define('DB_HOST', 'localhost');
define('DB_NAME', 'comicverse');
define('DB_USER', 'root');
define('DB_PASS', 'admin123');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function redirect($path) {
    // AJAX requests get JSON instead of a page redirect
    if (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest') {
        $data = [
            'redirect' => BASE_URL . ltrim($path, '/'),
            'error'    => $_SESSION['flash_error'] ?? null,
        ];
        unset($_SESSION['flash_error']);
        // keep the success message for the login page after registering
        if ($path !== 'login') {
            $data['success'] = $_SESSION['flash_success'] ?? null;
            unset($_SESSION['flash_success']);
        }
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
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
