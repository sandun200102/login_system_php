<?php
require_once __DIR__ . '/../models/User.php';

class AuthController {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function showLogin($error = '') {
        require __DIR__ . '/../views/auth/login.php';
    }

    public function showRegister($error = '', $success = '') {
        require __DIR__ . '/../views/auth/register.php';
    }

    public function showDashboard() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?action=login");
            exit;
        }
        require __DIR__ . '/../views/dashboard.php';
    }

    public function handleRegister() {
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($username) || empty($email) || empty($password)) {
            return $this->showRegister("All fields are required.");
        }

        if ($this->userModel->findByIdentifier($username) || $this->userModel->findByIdentifier($email)) {
            return $this->showRegister("Username or Email already exists.");
        }

        if ($this->userModel->register($username, $email, $password)) {
            return $this->showRegister('', "Registration successful! You can now log in.");
        }

        return $this->showRegister("Failed to create account.");
    }

    public function handleLogin() {
        $identifier = trim($_POST['identifier'] ?? '');
        $password = $_POST['password'] ?? '';

        $user = $this->userModel->findByIdentifier($identifier);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            header("Location: index.php?action=dashboard");
            exit;
        }

        return $this->showLogin("Invalid credentials.");
    }

    public function logout() {
        $_SESSION = [];
        session_destroy();
        header("Location: index.php?action=login");
        exit;
    }
}