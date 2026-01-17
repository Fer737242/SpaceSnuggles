<?php

namespace App\Data;

use App\Models\User;
use PDO;

require_once 'Database.php';

class UserRepository
{
    private $db;

    public function __construct()
    {
        $database = new \Database();
        $this->db = $database->getConnection();
    }

    public function emailExists($email)
    {
        $query = "SELECT user_id FROM user WHERE email = :email";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return true;
        }
        return false;
    }

    public function create(User $user)
    {
        $query = "INSERT INTO user (email, password, role) VALUES (:email, :password, :role)";

        $stmt = $this->db->prepare($query);
        $hashed_password = password_hash($user->password, PASSWORD_DEFAULT);

        $stmt->bindParam(':email', $user->email);
        $stmt->bindParam(':password', $hashed_password);
        $stmt->bindParam(':role', $user->role);

        return $stmt->execute();
    }

    public function findByEmail($email)
    {
        $query = "SELECT * FROM user WHERE email = :email";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        return $stmt->fetch();
    }
}