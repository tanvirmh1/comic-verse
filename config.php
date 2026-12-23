<?php

function is_https(): bool
{
    return !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off";
}

function is_ajax(): bool
{
    return strtolower($_SERVER["HTTP_X_REQUESTED_WITH"] ?? "") === "xmlhttprequest";
}

function json_response(array $data, int $status = 200): void
{
    http_response_code($status);
    header("Content-Type: application/json; charset=utf-8");
    echo json_encode($data);
    exit();
}

$scriptDir = rtrim(str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"] ?? "")), "/");

define("BASE_URL", $scriptDir . "/");
define("ROUTE_URL", BASE_URL . "index.php?route=");
define("COOKIE_CONSENT_NAME", "cv_cookie_consent");
define("REMEMBER_IDENTITY_COOKIE", "cv_remember_identity");
define("REMEMBER_TOKEN_COOKIE", "cv_remember_token");
define("REMEMBER_DURATION", 30 * 24 * 60 * 60);

session_set_cookie_params([
    "lifetime" => 0,
    "path" => "/",
    "secure" => is_https(),
    "httponly" => true,
    "samesite" => "Lax"
]);
session_start();

function route_url(string $route): string
{
    return ROUTE_URL . $route;
}

function redirect(string $route): void
{
    header("Location: " . route_url($route));
    exit();
}

function cookie_value(string $name): string
{
    $value = $_COOKIE[$name] ?? "";
    return is_string($value) ? $value : "";
}

function set_app_cookie(string $name, string $value, int $duration, bool $httpOnly): void
{
    setcookie($name, $value, [
        "expires" => time() + $duration,
        "path" => "/",
        "secure" => is_https(),
        "httponly" => $httpOnly,
        "samesite" => "Lax"
    ]);
    $_COOKIE[$name] = $value;
}

function expire_cookie(string $name, bool $httpOnly): void
{
    setcookie($name, "", [
        "expires" => time() - 3600,
        "path" => "/",
        "secure" => is_https(),
        "httponly" => $httpOnly,
        "samesite" => "Lax"
    ]);
    unset($_COOKIE[$name]);
}

function clean_input($data): string
{
    if (!is_string($data)) {
        return "";
    }
    return stripslashes(trim($data));
}

function clean_id($data): int
{
    $id = filter_var(clean_input($data), FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
    return ($id === false) ? 0 : $id;
}

function clean_filter(array $allowed): string
{
    $source = ($_SERVER["REQUEST_METHOD"] === "POST") ? $_POST : $_GET;
    $filter = clean_input($source["filter"] ?? "all");
    return in_array($filter, $allowed, true) ? $filter : "all";
}

function verify_user_password(string $password, $hash): bool
{
    if (!is_string($hash) || $hash === "") {
        return false;
    }
    return password_verify($password, $hash) || hash_equals($hash, $password);
}

function start_admin_session(array $user): void
{
    session_regenerate_id(true);
    $_SESSION["user_id"] = (int) $user["id"];
    $_SESSION["user_name"] = $user["full_name"];
    $_SESSION["user_username"] = $user["username"];
    $_SESSION["user_email"] = $user["email"];
    $_SESSION["user_role"] = $user["role"];
}

function is_logged_in(): bool
{
    global $conn;

    if (!empty($_SESSION["user_id"])) {
        return true;
    }

    $token = cookie_value(REMEMBER_TOKEN_COOKIE);

    if (cookie_value(COOKIE_CONSENT_NAME) !== "accepted" || $token === "") {
        return false;
    }

    require_once __DIR__ . "/app/Models/UserModel.php";
    $users = new UserModel($conn);
    $user = $users->findByRememberToken(hash("sha256", $token));

    if (
        $user === null
        || strtotime((string) $user["remember_expires_at"]) < time()
        || $user["role"] !== "admin"
        || $user["status"] !== "active"
    ) {
        expire_cookie(REMEMBER_TOKEN_COOKIE, true);
        return false;
    }

    start_admin_session($user);
    return true;
}

function require_role(string $role): void
{
    if (!is_logged_in()) {
        if (is_ajax()) {
            json_response([
                "success" => false,
                "loginRequired" => true,
                "redirect" => route_url("login"),
                "message" => "Please login first."
            ], 401);
        }
        redirect("login");
    }

    if (($_SESSION["user_role"] ?? "") !== $role) {
        if (is_ajax()) {
            json_response(["success" => false, "message" => "Access denied."], 403);
        }
        redirect("login");
    }
}

require_once __DIR__ . "/app/Core/database.php";
