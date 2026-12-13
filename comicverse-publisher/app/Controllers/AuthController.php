<?php
class AuthController {

    public function showLogin() {
        if (is_logged_in()) $this->afterLogin();
        require __DIR__ . '/../Views/auth/login.php';
    }

    public function login() {
        global $conn;

        $email    = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';

        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$user || !password_verify($password, $user['password'])) {
            $_SESSION['flash_error'] = 'Invalid email or password.';
            redirect('login');
        }

        $_SESSION['user_id']    = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role']  = $user['role'];

        $this->afterLogin();
    }

    private function afterLogin() {
        $role = $_SESSION['user_role'] ?? 'client';
        if ($role === 'publisher' || $role === 'admin') {
            redirect('publisher/dashboard');
        }
        redirect('login');
    }

    public function logout() {
        session_destroy();
        redirect('login');
    }
}