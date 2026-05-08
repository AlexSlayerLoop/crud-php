<?php
/**
 * Application Entry Point
 */

// Start session
session_start();

// Load configuration and classes
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/models/Database.php';
require_once __DIR__ . '/../src/models/User.php';
require_once __DIR__ . '/../src/controllers/AuthController.php';
require_once __DIR__ . '/../src/controllers/UserController.php';

// Initialize database and models
$db = new Database();
$user = new User($db);

// Get requested page
$page = $_GET['page'] ?? 'login';
$action = $_POST['action'] ?? null;

// Handle authentication
$authController = new AuthController($user);

// Check if user is logging out
if ($page === 'logout') {
    $authController->logout();
    header('Location: ' . APP_URL . '/?page=login');
    exit;
}

// Check if user is authenticated
$isAuthenticated = AuthController::isAuthenticated();

// Handle login page
if ($page === 'login' || !$isAuthenticated) {
    // Handle login action
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'login') {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        $result = $authController->login($email, $password);

        if ($result['success']) {
            header('Location: ' . APP_URL . '/?page=dashboard');
            exit;
        } else {
            $errors = $result['errors'];
        }
    }

    if ($isAuthenticated) {
        header('Location: ' . APP_URL . '/?page=dashboard');
        exit;
    }

    include __DIR__ . '/../src/views/login.php';
    exit;
}

// If not authenticated, redirect to login
if (!$isAuthenticated) {
    header('Location: ' . APP_URL . '/?page=login');
    exit;
}

// Initialize user controller
$userController = new UserController($user);

// Route to appropriate view
switch ($page) {
    case 'dashboard':
        $users = $userController->getAllUsers();
        include __DIR__ . '/../src/views/dashboard.php';
        break;

    case 'users':
        $users = $userController->getAllUsers();
        include __DIR__ . '/../src/views/user_list.php';
        break;

    case 'user-create':
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'create') {
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $birthdate = $_POST['birthdate'] ?? '';
            $phone = $_POST['phone'] ?? '';

            $result = $userController->createUser($name, $email, $password, $birthdate, $phone);

            if ($result['success']) {
                $_SESSION['success'] = 'User created successfully';
                header('Location: ' . APP_URL . '/?page=users');
                exit;
            } else {
                $errors = $result['errors'];
            }
        }

        include __DIR__ . '/../src/views/user_form.php';
        break;

    case 'user-edit':
        $userId = $_GET['id'] ?? null;

        if (!$userId) {
            header('Location: ' . APP_URL . '/?page=users');
            exit;
        }

        $editUser = $userController->getUserById($userId);

        if (!$editUser) {
            header('Location: ' . APP_URL . '/?page=users');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'edit') {
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            $birthdate = $_POST['birthdate'] ?? '';
            $phone = $_POST['phone'] ?? '';

            $result = $userController->updateUser($userId, $name, $email, $birthdate, $phone);

            if ($result['success']) {
                $_SESSION['success'] = 'User updated successfully';
                header('Location: ' . APP_URL . '/?page=users');
                exit;
            } else {
                $errors = $result['errors'];
            }
        }

        include __DIR__ . '/../src/views/edit_user.php';
        break;

    case 'user-delete':
        $userId = $_GET['id'] ?? null;

        if (!$userId) {
            header('Location: ' . APP_URL . '/?page=users');
            exit;
        }

        $deleteUser = $userController->getUserById($userId);

        if (!$deleteUser) {
            header('Location: ' . APP_URL . '/?page=users');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $result = $userController->deleteUser($userId);

            if ($result['success']) {
                $_SESSION['success'] = 'User deleted successfully';
                header('Location: ' . APP_URL . '/?page=users');
                exit;
            }
        }

        $userEmail = $deleteUser['email'];
        include __DIR__ . '/../src/views/delete_user.php';
        break;

    default:
        header('Location: ' . APP_URL . '/?page=dashboard');
        exit;
}
