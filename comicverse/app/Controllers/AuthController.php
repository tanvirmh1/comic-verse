<?php

require_once __DIR__ . "/../Models/UserModel.php";

class AuthController
{
    private function users(): UserModel
    {
        global $conn;
        return new UserModel($conn);
    }

    public function showLogin()
    {
        if (is_logged_in()) {
            redirect("admin/dashboard");
        }

        $consentStatus = cookie_value(COOKIE_CONSENT_NAME) ?: ($_SESSION["cookie_consent"] ?? "");
        $showCookieBanner = ($consentStatus === "");
        $cookiesAccepted = ($consentStatus === "accepted");
        $rememberedIdentity = $cookiesAccepted ? cookie_value(REMEMBER_IDENTITY_COOKIE) : "";
        $rememberedChecked = $cookiesAccepted && ($rememberedIdentity !== "");
        $flashError = $_SESSION["flash_error"] ?? "";
        unset($_SESSION["flash_error"]);

        require __DIR__ . "/../Views/auth/login.php";
    }

    public function saveCookieConsent()
    {
        $choice = ($_POST["consent"] ?? "") === "accepted" ? "accepted" : "rejected";

        if ($choice === "accepted") {
            $_SESSION["cookie_consent"] = "accepted";
            set_app_cookie(COOKIE_CONSENT_NAME, "accepted", REMEMBER_DURATION, false);
        } else {
            $_SESSION["cookie_consent"] = "rejected";
            set_app_cookie(COOKIE_CONSENT_NAME, "rejected", REMEMBER_DURATION, false);
            expire_cookie(REMEMBER_IDENTITY_COOKIE, false);
            expire_cookie(REMEMBER_TOKEN_COOKIE, true);
        }

        if (is_ajax()) {
            json_response(["success" => true, "consent" => $choice]);
        }
        redirect("login");
    }

    public function login()
    {
        $users = $this->users();

        $consentStatus = cookie_value(COOKIE_CONSENT_NAME) ?: ($_SESSION["cookie_consent"] ?? "");
        if ($consentStatus === "") {
            if (is_ajax()) {
                json_response([
                    "success" => false,
                    "needConsent" => true,
                    "message" => "Please accept or reject cookies first."
                ], 400);
            }
            $_SESSION["flash_error"] = "Please accept or reject cookies first.";
            redirect("login");
        }

        $identity = clean_input($_POST["identity"] ?? "");
        $password = is_string($_POST["password"] ?? "") ? ($_POST["password"] ?? "") : "";
        $rememberMe = !empty($_POST["rememberMe"]) && $_POST["rememberMe"] !== "0";

        if ($identity === "" || strlen($password) < 6) {
            if (is_ajax()) {
                json_response(["success" => false, "message" => "Invalid email/username or password."], 422);
            }
            $_SESSION["flash_error"] = "Invalid email/username or password.";
            redirect("login");
        }

        $user = $users->findForLogin($identity);

        if (!$user || !verify_user_password($password, $user["password"])) {
            if (is_ajax()) {
                json_response(["success" => false, "message" => "Incorrect email/username or password."], 401);
            }
            $_SESSION["flash_error"] = "Incorrect email/username or password.";
            redirect("login");
        }

        if ($user["role"] !== "admin" || $user["status"] !== "active") {
            $message = "Only active administrators can log in to this panel.";
            if (is_ajax()) {
                json_response(["success" => false, "message" => $message], 403);
            }
            $_SESSION["flash_error"] = $message;
            redirect("login");
        }

        if (!password_verify($password, $user["password"])) {
            $users->updatePassword((int) $user["id"], password_hash($password, PASSWORD_DEFAULT));
        }

        start_admin_session($user);

        if ($consentStatus === "accepted" && $rememberMe) {
            $rawToken = bin2hex(random_bytes(32));
            $tokenHash = hash("sha256", $rawToken);
            $expiresAt = date("Y-m-d H:i:s", time() + REMEMBER_DURATION);

            $users->setRememberToken((int) $user["id"], $tokenHash, $expiresAt);

            set_app_cookie(REMEMBER_IDENTITY_COOKIE, $identity, REMEMBER_DURATION, false);
            set_app_cookie(REMEMBER_TOKEN_COOKIE, $rawToken, REMEMBER_DURATION, true);
        } else {
            $users->clearRememberToken((int) $user["id"]);

            expire_cookie(REMEMBER_IDENTITY_COOKIE, false);
            expire_cookie(REMEMBER_TOKEN_COOKIE, true);
        }

        if (is_ajax()) {
            json_response([
                "success" => true,
                "redirect" => route_url("admin/dashboard"),
                "message" => "Admin Login Successful!"
            ]);
        }

        redirect("admin/dashboard");
    }

    public function logout()
    {
        if (!empty($_SESSION["user_id"])) {
            $this->users()->clearRememberToken((int) $_SESSION["user_id"]);
        }

        expire_cookie(REMEMBER_TOKEN_COOKIE, true);

        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), "", [
                "expires" => time() - 42000,
                "path" => $params["path"],
                "domain" => $params["domain"],
                "secure" => $params["secure"],
                "httponly" => $params["httponly"],
                "samesite" => $params["samesite"] ?? "Lax"
            ]);
        }
        session_destroy();
        redirect("login");
    }
}
