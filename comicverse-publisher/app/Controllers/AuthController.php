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

    private function redirectAfterLogin() {
        $role = $_SESSION['user_role'] ?? 'client';
        if ($role === 'publisher' || $role === 'admin') {
            redirect('publisher/dashboard');
        }
        redirect('home');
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
        session_destroy();
        redirect('login');
    }
}