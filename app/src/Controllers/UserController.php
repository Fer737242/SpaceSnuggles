<?php

namespace App\Controllers;

use App\Data\UserRepository;
use App\Models\User;

require_once __DIR__ . '/../data/UserRepository.php';
require_once __DIR__ . '/../Models/User.php';

class UserController
{
    private $userRepository;

    public function __construct()
    {
        $this->userRepository = new UserRepository();
    }

    public function register()
    {
        // Update path to view
        require __DIR__ . '/../Views/register.php';
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'];
            $password = $_POST['password'];

            if ($this->userRepository->emailExists($email)) {
                echo "<div class='alert alert-danger'>Email already taken!</div>";
                $this->register();
                return;
            }

            $newUser = new User($email, $password);

            if ($this->userRepository->create($newUser)) {
                // Redirect to homepage or login
                header("Location: /");
                exit();
            } else {
                echo "Something went wrong.";
            }
        }
    }
    public function login()
    {
        require __DIR__ . '/../Views/login.php';
    }

    public function authenticate()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'];
            $password = $_POST['password'];

            $userData = $this->userRepository->findByEmail($email);

            if ($userData && password_verify($password, $userData['password'])) {
                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }

                $_SESSION['user_id'] = $userData['user_id'];
                $_SESSION['role'] = $userData['role'];
                $_SESSION['email'] = $userData['email'];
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
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_unset();
        session_destroy();
        header("Location: /login");
        exit();
    }
}