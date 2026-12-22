<?php
// app/Controllers/AuthController.php
require_once __DIR__ . '/../Models/User.php';

class AuthController extends Controller {

    public function showLogin() {
        if (is_logged_in()) $this->redirectAfterLogin();
        $this->view('auth/login');
    }

    public function login() {
        $email    = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';

        $userModel = new User();
        $user = $userModel->verify($email, $password);

        if (!$user) {
            $_SESSION['flash_error'] = 'Invalid email or password.';
            redirect('login');
        }

        $_SESSION['user_id']    = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role']  = $user['role'];

        $this->redirectAfterLogin();
    }
// login page redirect of all roles
   private function redirectAfterLogin() {
    $role = $_SESSION['user_role'] ?? 'client';

    if ($role === 'admin') {
        redirect('admin');
    } elseif ($role === 'publisher') {
        redirect('publisher/dashboard');
    } else {
        redirect('client');
    }
}

    public function showRegister() {
        $this->view('auth/register');
    }

    public function register() {
        $email    = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';
        $confirm  = $_POST['confirm_password'] ?? '';

        if ($password !== $confirm) {
            $_SESSION['flash_error'] = 'Passwords do not match.';
            redirect('register');
        }

        $userModel = new User();
        if ($userModel->findByEmail($email)) {
            $_SESSION['flash_error'] = 'Email is already registered.';
            redirect('register');
        }

        $userModel->create($email, $password, 'client');
        $_SESSION['flash_success'] = 'Registration successful! Please log in.';
        redirect('login');
    }

   public function logout() {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params['path'], $params['domain'],
            $params['secure'], $params['httponly']);
    }
    session_destroy();
    redirect('login');
}

//admin and client 
public function adminHome() {
    require_role('admin');
    echo '<!DOCTYPE html><html><head><title>Admin</title>
          <link rel="stylesheet" href="'.BASE_URL.'public/css/global.css">
          <link rel="stylesheet" href="'.BASE_URL.'public/css/dashboard.css">
          </head><body>
          <main class="main-content">
            <div class="page-header"><h1>Admin Panel</h1>
            <p>Logged in as '.e($_SESSION['user_email']).'</p></div>
            <div class="card"><p>This is the admin demo page.</p></div>
            <div style="margin-top:20px;">
              <a href="'.BASE_URL.'logout" class="btn-primary"
                 style="text-decoration:none;display:inline-block;"
                 onclick="return confirm(\'Logout?\');">Logout</a>
            </div>
          </main></body></html>';
    exit;
}

public function clientHome() {
    require_role('client');
    echo '<!DOCTYPE html><html><head><title>Client</title>
          <link rel="stylesheet" href="'.BASE_URL.'public/css/global.css">
          <link rel="stylesheet" href="'.BASE_URL.'public/css/dashboard.css">
          </head><body>
          <main class="main-content">
            <div class="page-header"><h1>Reader Home</h1>
            <p>Logged in as '.e($_SESSION['user_email']).'</p></div>
            <div class="card"><p>This is the client demo page.</p></div>
            <div style="margin-top:20px;">
              <a href="'.BASE_URL.'logout" class="btn-primary"
                 style="text-decoration:none;display:inline-block;"
                 onclick="return confirm(\'Logout?\');">Logout</a>
            </div>
          </main></body></html>';
    exit;
}

}