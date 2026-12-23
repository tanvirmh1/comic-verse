<?php

require_once __DIR__ . "/config.php";
require_once __DIR__ . "/app/Controllers/AuthController.php";
require_once __DIR__ . "/app/Controllers/DashboardController.php";
require_once __DIR__ . "/app/Controllers/UserController.php";
require_once __DIR__ . "/app/Controllers/ContentController.php";
require_once __DIR__ . "/app/Controllers/ModerationController.php";
require_once __DIR__ . "/app/Controllers/AnnouncementController.php";

$routes = [
    "GET login" => ["AuthController", "showLogin"],
    "POST login" => ["AuthController", "login"],
    "POST cookie-consent" => ["AuthController", "saveCookieConsent"],
    "GET logout" => ["AuthController", "logout"],

    "GET admin/dashboard" => ["DashboardController", "index"],
    "GET admin/dashboard/data" => ["DashboardController", "data"],
    "POST admin/dashboard/approve" => ["DashboardController", "approve"],
    "POST admin/dashboard/reject" => ["DashboardController", "reject"],

    "GET admin/users" => ["UserController", "index"],
    "GET admin/users/data" => ["UserController", "data"],
    "POST admin/users/suspend" => ["UserController", "suspend"],
    "POST admin/users/reactivate" => ["UserController", "reactivate"],
    "POST admin/users/delete" => ["UserController", "destroy"],
    "POST admin/users/approve" => ["UserController", "approve"],
    "POST admin/users/reject" => ["UserController", "reject"],

    "GET admin/content" => ["ContentController", "index"],
    "GET admin/content/data" => ["ContentController", "data"],
    "POST admin/content/approve" => ["ContentController", "approve"],
    "POST admin/content/reject" => ["ContentController", "reject"],
    "POST admin/content/delete" => ["ContentController", "destroy"],

    "GET admin/moderation" => ["ModerationController", "index"],
    "GET admin/moderation/data" => ["ModerationController", "data"],
    "POST admin/moderation/resolve" => ["ModerationController", "resolve"],
    "POST admin/moderation/delete" => ["ModerationController", "destroy"],

    "GET admin/announcements" => ["AnnouncementController", "index"],
    "GET admin/announcements/data" => ["AnnouncementController", "data"],
    "POST admin/announcements/store" => ["AnnouncementController", "store"],
    "POST admin/announcements/delete" => ["AnnouncementController", "destroy"]
];

$route = $_GET["route"] ?? "";
$route = is_string($route) ? trim($route, "/") : "";

if ($route === "") {
    redirect(is_logged_in() ? "admin/dashboard" : "login");
}

$key = $_SERVER["REQUEST_METHOD"] . " " . $route;

if (!isset($routes[$key])) {
    if (is_ajax()) {
        json_response(["success" => false, "message" => "Route not found."], 404);
    }
    http_response_code(404);
    echo "Page not found.";
    exit();
}

[$class, $method] = $routes[$key];
$controller = new $class();
$controller->$method();
