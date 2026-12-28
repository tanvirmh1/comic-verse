<?php

require_once __DIR__ . "/config/config.php";

$routes = [
    // Public site
    "GET " => ["SiteController", "home"],
    "GET comics" => ["SiteController", "comics"],
    "GET novels" => ["SiteController", "novels"],
    "GET genres" => ["SiteController", "genres"],
    "GET series" => ["SiteController", "series"],
    "GET reader" => ["SiteController", "reader"],
    "POST comment" => ["CommentController", "store"],
    "GET search" => ["SiteController", "search"],
    "GET bookmark" => ["BookmarkController", "status"],
    "POST bookmark" => ["BookmarkController", "toggle"],

    // Accounts (one login for every role)
    "GET login" => ["AuthController", "showLogin"],
    "POST login" => ["AuthController", "login"],
    "GET register" => ["AuthController", "showRegister"],
    "POST register" => ["AuthController", "register"],
    "GET check-email" => ["AuthController", "checkEmail"],
    "POST cookie-consent" => ["AuthController", "saveCookieConsent"],
    "GET logout" => ["AuthController", "logout"],

    // Publisher panel
    "GET publisher/dashboard" => ["PublisherController", "dashboard"],
    "GET publisher/series" => ["PublisherController", "series"],
    "POST publisher/series/store" => ["PublisherController", "storeSeries"],
    "POST publisher/series/update" => ["PublisherController", "updateSeries"],
    "POST publisher/series/delete" => ["PublisherController", "deleteSeries"],
    "GET publisher/upload" => ["ChapterController", "create"],
    "POST publisher/upload" => ["ChapterController", "store"],
    "GET publisher/chapters" => ["ChapterController", "index"],
    "POST publisher/chapters/reorder" => ["ChapterController", "reorder"],
    "POST publisher/chapters/publish" => ["ChapterController", "publish"],
    "POST publisher/chapters/delete" => ["ChapterController", "destroy"],
    "GET publisher/analytics" => ["PublisherController", "analytics"],
    "GET publisher/comments" => ["PublisherController", "comments"],
    "POST publisher/comments/reply" => ["CommentController", "reply"],

    // Admin panel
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
$key = $_SERVER["REQUEST_METHOD"] . " " . $route;

if (!isset($routes[$key])) {
    if (is_ajax()) {
        json_response(["success" => false, "message" => "Route not found."], 404);
    }
    http_response_code(404);
    exit("Page not found.");
}

[$class, $method] = $routes[$key];
require_once __DIR__ . "/app/Controllers/" . $class . ".php";
(new $class())->$method();
