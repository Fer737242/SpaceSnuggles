<?php

namespace App\Controllers;

use App\Services\UserService;
use App\Security\CsrfToken;

class UserController
{
    private $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function register()
    {
        require __DIR__ . '/../Views/register.php';
    }

    public function store()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!isset($_POST['csrf_token']) || !CsrfToken::validate($_POST['csrf_token'])) {
                header('Location: /register?error=invalid_token');
                exit;
            }
            $email = $_POST['email'];
            $password = $_POST['password'];
            $result = $this->userService->registerUser($email, $password);
            if ($result['success']) {
                $user = $result['user'];
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['email'] = $user['email'];
                CsrfToken::generate();
                header("Location: /profile");
                exit();
            } else {
                echo "<div class='alert alert-danger'>" . $result['message'] . "</div>";
                $this->register();
            }
        }
    }

    public function login()
    {
        require __DIR__ . '/../Views/login.php';
    }

    public function authenticate()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!isset($_POST['csrf_token']) || !CsrfToken::validate($_POST['csrf_token'])) {
                header('Location: /login?error=invalid_token');
                exit;
            }
            $email = $_POST['email'];
            $password = $_POST['password'];
            $user = $this->userService->attemptLogin($email, $password);
            if ($user) {
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['user_name'] = $user['first_name'];
                $_SESSION['role'] = $user['role'] ?? 'user';
                $_SESSION['email'] = $user['email'];
                CsrfToken::generate();
                header("Location: /");
                exit();
            } else {
                echo "<div class='alert alert-danger'>Invalid coordinates (email/password).</div>";
                $this->login();
            }
        }
    }

    public function logout()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        session_unset();
        session_destroy();
        header("Location: /login");
        exit();
    }

    public function deleteAccount()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();

        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
        if (!isset($_POST['csrf_token']) || !CsrfToken::validate($_POST['csrf_token'])) {
            header('Location: /profile?error=invalid_token');
            exit;
        }
        if ($this->userService->softDeleteUser($_SESSION['user_id'])) {
            $_SESSION = [];
            session_destroy();
            header("Location: /?account_deleted=true");
            exit;
        } else {
            header("Location: /profile?error=delete_failed");
            exit;
        }
    }
}
