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
            $password = $_POST['password']; // Raw 
            if ($this->userRepository->emailExists($email)) {
                echo "<div class='alert alert-danger'>Email already taken!</div>";
                $this->register();
                return;
            }
            // Pass the RAW password to the User model.  The Repository will handle the hashing inside the create() method
            $newUser = new User($email, $password);
            if ($this->userRepository->create($newUser)) {
                $dbUser = $this->userRepository->findByEmail($email);
                if ($dbUser) {
                    if (session_status() === PHP_SESSION_NONE) {
                        session_start();
                    }
                    $_SESSION['user_id'] = $dbUser['user_id'];
                    $_SESSION['email'] = $dbUser['email'];
                    header("Location: /profile");
                    exit();
                }
            } else {
                echo "Something went wrong during registration.";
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
                $_SESSION['user_name'] = $userData['first_name'];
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