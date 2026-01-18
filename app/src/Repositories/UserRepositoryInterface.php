<?php

namespace App\Repositories;

use App\Models\User;

interface UserRepositoryInterface
{
    public function create(User $user);
    public function findByEmail($email);
    public function emailExists($email);
    public function softDeleteUser(int $userId): bool;
}
