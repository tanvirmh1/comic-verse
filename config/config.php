<?php

/* ---------- Settings: change these if your MySQL login differs ---------- */
define("DB_HOST", "localhost");
define("DB_USER", "root");
define("DB_PASS", "");
define("DB_NAME", "comicverse_db");

date_default_timezone_set("Asia/Dhaka");

$scriptDir = rtrim(str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"] ?? "")), "/");
define("BASE_URL", $scriptDir . "/");
define("ROUTE_URL", BASE_URL . "index.php?route=");
define("ROOT_PATH", dirname(__DIR__));
define("COOKIE_CONSENT_NAME", "cv_cookie_consent");
define("REMEMBER_IDENTITY_COOKIE", "cv_remember_identity");
define("REMEMBER_TOKEN_COOKIE", "cv_remember_token");
define("REMEMBER_DURATION", 30 * 24 * 60 * 60);

require_once ROOT_PATH . "/app/Core/helpers.php";

/* Show the real error on your own computer instead of a blank "Server error". */
set_exception_handler(function (Throwable $error) {
    error_log((string) $error);
    $local = in_array($_SERVER["REMOTE_ADDR"] ?? "", ["127.0.0.1", "::1"], true);
    $message = $local ? $error->getMessage() . " (run check.php)" : "Something went wrong.";
    if (is_ajax()) {
        json_response(["success" => false, "message" => $message], 500);
    }
    http_response_code(500);
    exit(e($message));
});

session_name("COMICVERSESESSID");
session_set_cookie_params([
    "lifetime" => 0,
    "path" => "/",
    "secure" => is_https(),
    "httponly" => true,
    "samesite" => "Lax"
]);
session_start();

require_once __DIR__ . "/database.php";
require_once ROOT_PATH . "/app/Core/auth.php";
