<?php

require_once __DIR__ . "/../Models/UserModel.php";
require_once __DIR__ . "/../Models/ApplicationModel.php";

class AuthController
{
    private UserModel $users;

    public function __construct()
    {
        global $conn;
        $this->users = new UserModel($conn);
    }

    private function consent(): string
    {
        return cookie_value(COOKIE_CONSENT_NAME) ?: ($_SESSION["cookie_consent"] ?? "");
    }

    private function fail(string $message, int $status): void
    {
        if (is_ajax()) {
            json_response(["success" => false, "message" => $message], $status);
        }
        flash($message);
        redirect("login");
    }

    public function showLogin()
    {
        $user = current_user();
        if ($user !== null) {
            redirect(home_route($user["role"]));
        }

        $consent = $this->consent();
        $remembered = $consent === "accepted" ? cookie_value(REMEMBER_IDENTITY_COOKIE) : "";

        view("auth/login", [
            "consentStatus" => $consent,
            "rememberedIdentity" => $remembered,
            "flash" => take_flash()
        ]);
    }

    public function saveCookieConsent()
    {
        $choice = ($_POST["consent"] ?? "") === "accepted" ? "accepted" : "rejected";
        $_SESSION["cookie_consent"] = $choice;
        set_app_cookie(COOKIE_CONSENT_NAME, $choice, REMEMBER_DURATION, false);

        if ($choice === "rejected") {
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
        $consent = $this->consent();
        if ($consent === "") {
            if (is_ajax()) {
                json_response(["success" => false, "needConsent" => true, "message" => "Please accept or reject cookies first."], 400);
            }
            $this->fail("Please accept or reject cookies first.", 400);
        }

        $identity = clean_input($_POST["identity"] ?? "");
        $password = is_string($_POST["password"] ?? null) ? $_POST["password"] : "";
        $rememberMe = !empty($_POST["rememberMe"]) && $_POST["rememberMe"] !== "0";

        $user = $identity === "" ? null : $this->users->findForLogin($identity);

        if ($user === null || !password_verify($password, $user["password"])) {
            $this->fail("Incorrect email/username or password.", 401);
        }
        if ($user["status"] !== "active") {
            $this->fail("This account is not active.", 403);
        }

        start_user_session($user);

        if ($consent === "accepted" && $rememberMe) {
            $token = bin2hex(random_bytes(32));
            $this->users->setRememberToken((int) $user["id"], hash("sha256", $token), date("Y-m-d H:i:s", time() + REMEMBER_DURATION));
            set_app_cookie(REMEMBER_IDENTITY_COOKIE, $identity, REMEMBER_DURATION, false);
            set_app_cookie(REMEMBER_TOKEN_COOKIE, $token, REMEMBER_DURATION, true);
        } else {
            $this->users->clearRememberToken((int) $user["id"]);
            expire_cookie(REMEMBER_IDENTITY_COOKIE, false);
            expire_cookie(REMEMBER_TOKEN_COOKIE, true);
        }

        if (is_ajax()) {
            json_response(["success" => true, "redirect" => route_url(home_route($user["role"])), "message" => "Login successful!"]);
        }
        redirect(home_route($user["role"]));
    }

    public function showRegister(array $errors = [])
    {
        view("auth/register", ["errors" => $errors]);
    }

    public function register()
    {
        global $conn;

        $email = strtolower(clean_input($_POST["email"] ?? ""));
        $username = clean_input($_POST["username"] ?? "");
        $password = is_string($_POST["password"] ?? null) ? $_POST["password"] : "";
        $confirm = is_string($_POST["confirmPassword"] ?? null) ? $_POST["confirmPassword"] : "";
        $wantsPublisher = !empty($_POST["publisher"]);
        $message = clean_input($_POST["message"] ?? "");
        $errors = [];

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
            $errors["email"] = "Please enter a valid email address.";
        } elseif ($this->users->emailExists($email)) {
            $errors["email"] = "An account with this email already exists.";
        }
        if (!preg_match('/^[A-Za-z0-9_.]{3,30}$/', $username)) {
            $errors["username"] = "Use 3-30 letters, numbers, dots or underscores.";
        } elseif ($this->users->usernameExists($username)) {
            $errors["username"] = "That username is taken.";
        }
        if (strlen($password) < 6) {
            $errors["password"] = "Password must be at least 6 characters.";
        }
        if ($password !== $confirm) {
            $errors["confirmPassword"] = "Passwords do not match.";
        }
        if ($wantsPublisher && ($message === "" || mb_strlen($message) > 255)) {
            $errors["message"] = "Tell us what you want to publish (up to 255 characters).";
        }

        if ($errors) {
            $this->showRegister($errors);
            return;
        }

        $this->users->create($username, $username, $email, password_hash($password, PASSWORD_DEFAULT));

        if ($wantsPublisher) {
            (new ApplicationModel($conn))->create($username, $email, $message);
        }

        flash($wantsPublisher ? "Account created. Your publisher request is waiting for admin approval." : "Account created. Please log in.");
        redirect("login");
    }

    public function checkEmail()
    {
        json_response(["exists" => $this->users->emailExists(strtolower(clean_input($_GET["email"] ?? "")))]);
    }

    public function logout()
    {
        if (!empty($_SESSION["user_id"])) {
            $this->users->clearRememberToken((int) $_SESSION["user_id"]);
        }
        expire_cookie(REMEMBER_TOKEN_COOKIE, true);

        $_SESSION = [];
        $p = session_get_cookie_params();
        setcookie(session_name(), "", ["expires" => time() - 42000, "path" => $p["path"], "secure" => $p["secure"], "httponly" => true, "samesite" => "Lax"]);
        session_destroy();
        redirect();
    }
}
