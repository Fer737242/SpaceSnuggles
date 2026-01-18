<?php

namespace App\Data;

use App\Models\User;

interface UserRepositoryInterface
{
    public function findByEmail($email);
    public function create(User $user);
}