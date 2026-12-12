<?php
// config.php — Database connection + helpers (mysqli style, like your sample)

$conn = new mysqli("localhost", "root", "", "comicverse");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Session bootstrap
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Base URL used by all links in views
define('BASE_URL', '/comicverse-publisher/');
define('APP_NAME', 'ComicVerse');

// ---------- Helpers ----------
function e($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

function redirect($path) {
    header("Location: " . BASE_URL . $path);
    exit;
}

function current_user() {
    return [
        'id'    => $_SESSION['user_id']    ?? null,
        'email' => $_SESSION['user_email'] ?? null,
        'role'  => $_SESSION['user_role']  ?? null,
    ];
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function require_role($role) {
    if (!is_logged_in()) {
        redirect('login');
    }
    if ($_SESSION['user_role'] !== $role) {
        redirect('login');
    }
}