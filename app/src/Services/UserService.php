<?php

namespace App\Services;

use App\Repositories\UserRepositoryInterface;
use App\Models\User;

class UserService
{
    private $userRepo;

    public function __construct(UserRepositoryInterface $userRepo)
    {
        $this->userRepo = $userRepo;
    }

    public function registerUser(string $email, string $password): array
    {
        if ($this->userRepo->emailExists($email)) {
            return ['success' => false, 'message' => 'Email already taken!'];
        }
        $newUser = new User($email, $password);
        if ($this->userRepo->create($newUser)) {
            $createdUser = $this->userRepo->findByEmail($email);
            return ['success' => true, 'user' => $createdUser];
        }
        return ['success' => false, 'message' => 'Database error during registration.'];
    }

    public function attemptLogin(string $email, string $password): ?array
    {
        $user = $this->userRepo->findByEmail($email);
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return null;
    }

    public function softDeleteUser(int $userId): bool
    {
        return $this->userRepo->softDeleteUser($userId);
    }
}
