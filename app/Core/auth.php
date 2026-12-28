<?php

require_once ROOT_PATH . "/app/Models/UserModel.php";

function start_user_session(array $user): void
{
    session_regenerate_id(true);
    $_SESSION["user_id"] = (int) $user["id"];
    $_SESSION["user_name"] = $user["full_name"];
    $_SESSION["username"] = $user["username"];
    $_SESSION["user_role"] = $user["role"];
}

/* Re-reads the user on each request, so suspending or deleting an account takes effect at once. */
function current_user(): ?array
{
    global $conn;
    static $cache = false;

    if ($cache !== false) {
        return $cache;
    }

    $users = new UserModel($conn);
    $user = null;

    if (!empty($_SESSION["user_id"])) {
        $user = $users->find((int) $_SESSION["user_id"]);
    } elseif (cookie_value(COOKIE_CONSENT_NAME) === "accepted" && cookie_value(REMEMBER_TOKEN_COOKIE) !== "") {
        $found = $users->findByRememberToken(hash("sha256", cookie_value(REMEMBER_TOKEN_COOKIE)));
        if ($found !== null && strtotime((string) $found["remember_expires_at"]) >= time() && $found["status"] === "active") {
            start_user_session($found);
            $user = $found;
        } else {
            expire_cookie(REMEMBER_TOKEN_COOKIE, true);
        }
    }

    if ($user !== null && $user["status"] !== "active") {
        $user = null;
    }

    if ($user === null) {
        unset($_SESSION["user_id"], $_SESSION["user_name"], $_SESSION["username"], $_SESSION["user_role"]);
    } else {
        $_SESSION["user_role"] = $user["role"];
    }

    return $cache = $user;
}

function require_role(string $role): array
{
    $user = current_user();

    if ($user === null) {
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

    if ($user["role"] !== $role) {
        if (is_ajax()) {
            json_response(["success" => false, "message" => "Access denied."], 403);
        }
        http_response_code(403);
        die("Access denied.");
    }

    return $user;
}

function home_route(string $role): string
{
    if ($role === "admin") {
        return "admin/dashboard";
    }
    return $role === "publisher" ? "publisher/dashboard" : "";
}
