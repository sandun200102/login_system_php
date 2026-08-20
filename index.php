<?php
session_start();
require_once __DIR__ . '/controllers/AuthController.php';

$auth = new AuthController();
$action = $_GET['action'] ?? 'login';

switch ($action) {
    case 'register':
        $auth->showRegister();
        break;
    case 'register_submit':
        $auth->handleRegister();
        break;
    case 'login_submit':
        $auth->handleLogin();
        break;
    case 'dashboard':
        $auth->showDashboard();
        break;
    case 'logout':
        $auth->logout();
        break;
    case 'login':
    default:
        $auth->showLogin();
        break;
}