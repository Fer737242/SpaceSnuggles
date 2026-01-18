<?php

namespace App\Repositories;

interface ProfileRepositoryInterface
{
    public function getByUserId($user_id);
    public function save($profile);
    public function getAllExcept($userId);
    public function getUniqueAttributes();
    public function filter($userId, $species = '', $planet = '');
}
