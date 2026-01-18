<?php

namespace App\Controllers;

// We use the Interface, not the concrete class
use App\Data\UserRepositoryInterface;
use App\Models\User;

class UserController
{
    private $userRepository;

    // DEPENDENCY INJECTION: 
    // We ask for the Interface. index.php will provide the actual Repository.
    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function register()
    {
        require __DIR__ . '/../Views/register.php';
    }

    public function store()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'];
            $password = $_POST['password'];

            if ($this->userRepository->emailExists($email)) {
                echo "<div class='alert alert-danger'>Email already taken!</div>";
                $this->register();
                return;
            }

            $newUser = new User($email, $password);

            // The repository handles the hashing inside create()
            if ($this->userRepository->create($newUser)) {
                $dbUser = $this->userRepository->findByEmail($email);

                if ($dbUser) {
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
        if (session_status() === PHP_SESSION_NONE) session_start();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'];
            $password = $_POST['password'];

            $userData = $this->userRepository->findByEmail($email);

            if ($userData && password_verify($password, $userData['password'])) {
                $_SESSION['user_id'] = $userData['user_id'];
                $_SESSION['user_name'] = $userData['first_name'];
                $_SESSION['role'] = $userData['role'] ?? 'user'; // Fallback if role is missing
                $_SESSION['email'] = $userData['email'];

                header("Location: /");
                exit();
            } else {
                // If login fails, show the login form again with error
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

        $userId = $_SESSION['user_id'];

        // Call the anonymize function from the Interface
        if ($this->userRepository->softDeleteUser($userId)) {
            // Kill the session immediately
            $_SESSION = [];
            session_destroy();

            // Redirect to home with a feedback message
            header("Location: /?account_deleted=true");
            exit;
        } else {
            // Handle error (optional)
            header("Location: /profile?error=delete_failed");
            exit;
        }
    }
}