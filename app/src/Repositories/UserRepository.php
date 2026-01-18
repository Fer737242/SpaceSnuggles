<?php

namespace App\Repositories;

use App\Models\User;
use PDO;

require_once __DIR__ . '/Database.php';

class UserRepository implements UserRepositoryInterface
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
        $query = "SELECT u.*, p.first_name 
              FROM user u 
              LEFT JOIN profiles p ON u.user_id = p.user_id 
              WHERE u.email = :email";

        $stmt = $this->db->prepare($query);
        $stmt->execute([':email' => $email]);
        return $stmt->fetch();
    }

    public function softDeleteUser(int $userId): bool
    {
        try {
            $this->db->beginTransaction();
            $stmt = $this->db->prepare("
                UPDATE user 
                SET email = CONCAT('deleted_', :id, '_', UUID(), '@void.com'), 
                    password = :random_pass 
                WHERE user_id = :id
            ");
            $randomPass = password_hash(bin2hex(random_bytes(16)), PASSWORD_BCRYPT);
            $stmt->execute([':id' => $userId, ':random_pass' => $randomPass]);
            $stmtProfile = $this->db->prepare("
                UPDATE profiles 
                SET first_name = 'Deleted',
                    last_name = 'User',
                    bio = 'This user has left the galaxy.', 
                    species = 'Unknown', 
                    planet = 'Unknown', 
                    profile_picture = 'default.png' 
                WHERE user_id = :id
            ");
            $stmtProfile->execute([':id' => $userId]);
            $stmtLikes = $this->db->prepare("DELETE FROM likes WHERE user_id = :id");
            $stmtLikes->execute([':id' => $userId]);
            $this->db->commit();
            return true;
        } catch (\PDOException $e) {
            $this->db->rollBack();
            return false;
        }
    }
}
