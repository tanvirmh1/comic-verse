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

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

function route_url(string $route = "", array $query = []): string
{
    $url = ROUTE_URL . $route;
    return $query ? $url . "&" . http_build_query($query) : $url;
}

function redirect(string $route = "", array $query = []): void
{
    header("Location: " . route_url($route, $query));
    exit();
}

function view(string $name, array $data = []): void
{
    extract($data);
    require ROOT_PATH . "/app/Views/" . $name . ".php";
}

function flash(string $message): void
{
    $_SESSION["flash"] = $message;
}

function take_flash(): string
{
    $message = $_SESSION["flash"] ?? "";
    unset($_SESSION["flash"]);
    return $message;
}

function clean_input($data): string
{
    return is_string($data) ? trim($data) : "";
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
    set_app_cookie($name, "", -3600, $httpOnly);
    unset($_COOKIE[$name]);
}
