<?php

require_once __DIR__ . '/../models/Admin.php';

class AuthController
{
    private Admin $admins;

    public function __construct(PDO $db)
    {
        $this->admins = new Admin($db);
    }

    public function login(): void
    {
        if (logged_in()) {
            redirect('contacts');
        }
        $error = '';
        $username = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            check_csrf();
            $username = post_text('username');
            $password = $_POST['password'] ?? '';
            $this->admins->resetExpiredLock();
            $admin = $this->admins->findByUsername($username);

            if ($admin && !$admin['is_locked']) {
                if (is_string($password) && strlen($password) <= 72
                    && !str_contains($password, "\0")
                    && password_verify($password, $admin['password_hash'])) {
                    $this->admins->resetFailures();
                    session_regenerate_id(true);
                    $_SESSION['admin_id'] = 1;
                    $_SESSION['username'] = $admin['username'];
                    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                    redirect('contacts');
                }
                $this->admins->recordFailure();
            }
            http_response_code(401);
            $error = 'Login failed. Check your details, or wait one minute after repeated attempts.';
        }
        render('auth/login', compact('error', 'username') + ['title' => 'Admin login']);
    }

    public function logout(): void
    {
        require_login();
        check_csrf();
        $_SESSION = [];
        $cookie = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 3600,
            'path' => $cookie['path'],
            'secure' => $cookie['secure'],
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_destroy();
        redirect('login');
    }
}
