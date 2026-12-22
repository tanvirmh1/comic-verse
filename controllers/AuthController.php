<?php
require_once __DIR__ . "/../config/db.php";
require_once __DIR__ . "/../models/User.php";

class AuthController
{
    private $userModel;

    public function __construct()
    {
        global $conn;
        $this->userModel = new User($conn);
    }

    public function showLogin()
    {
        $errors = array(
            "email" => "",
            "password" => "",
            "general" => ""
        );

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $email = strtolower(trim($_POST["email"] ?? ""));
            $password = $_POST["password"] ?? "";

            // Validate each login field separately using PHP.
            if ($email == "") {
                $errors["email"] = "Please enter your email.";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors["email"] = "Please enter a valid email address.";
            }

            if ($password == "") {
                $errors["password"] = "Please enter your password.";
            }

            if ($errors["email"] == "" && $errors["password"] == "") {
                $user = $this->userModel->login($email, $password);

                if ($user) {
                    session_regenerate_id(true);
                    $_SESSION["user_id"] = $user["id"];
                    $_SESSION["username"] = $user["username"];
                    // Save the login session before redirecting to the homepage.
                    session_write_close();
                    header("Location: index.php");
                    exit();
                } else {
                    $errors["general"] = "Incorrect email or password.";
                }
            }
        }

        require __DIR__ . "/../views/login.php";
    }

    public function showRegister()
    {
        $errors = array(
            "email" => "",
            "username" => "",
            "password" => "",
            "confirmPassword" => "",
            "general" => ""
        );

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $email = strtolower(trim($_POST["email"] ?? ""));
            $username = trim($_POST["username"] ?? "");
            $password = $_POST["password"] ?? "";
            $confirmPassword = $_POST["confirmPassword"] ?? "";

            // Check each field separately and show its message under that field.
            if ($email == "") {
                $errors["email"] = "Please enter your email.";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors["email"] = "Please enter a valid email address.";
            } elseif ($this->userModel->emailExists($email)) {
                $errors["email"] = "An account with this email already exists.";
            }

            if ($username == "") {
                $errors["username"] = "Please enter a username.";
            } elseif (strlen($username) < 3) {
                $errors["username"] = "Username must be at least 3 characters.";
            }

            if ($password == "") {
                $errors["password"] = "Please enter a password.";
            } elseif (strlen($password) < 6) {
                $errors["password"] = "Password must be at least 6 characters.";
            }

            if ($confirmPassword == "") {
                $errors["confirmPassword"] = "Please confirm your password.";
            } elseif ($password != "" && $password != $confirmPassword) {
                $errors["confirmPassword"] = "Passwords do not match.";
            }

            if (
                $errors["email"] == "" &&
                $errors["username"] == "" &&
                $errors["password"] == "" &&
                $errors["confirmPassword"] == ""
            ) {
                if ($this->userModel->register($email, $username, $password)) {
                    header("Location: login.php?registered=1");
                    exit();
                } else {
                    $errors["general"] = "Registration failed. Please try again.";
                }
            }
        }

        require __DIR__ . "/../views/register.php";
    }

    public function logout()
    {
        $_SESSION = array();
        session_unset();

        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), "", time() - 42000, $params["path"], $params["domain"], $params["secure"], $params["httponly"]);
        }

        session_destroy();
        header("Location: index.php");
        exit();
    }
}
