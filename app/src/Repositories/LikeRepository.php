<?php

namespace App\Repositories;

use PDO;

require_once 'Database.php';

class LikeRepository implements LikeRepositoryInterface
{
    private $db;

    public function __construct()
    {
        $database = new \Database();
        $this->db = $database->getConnection();
    }

    public function addLike($userId, $likedUserId)
    {
        $query = "INSERT IGNORE INTO likes (user_id, liked_user_id) VALUES (:u, :l)";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([':u' => $userId, ':l' => $likedUserId]);
    }

    public function getLikesByUser($userId)
    {
        $query = "SELECT p.* FROM profiles p 
                  JOIN likes l ON p.user_id = l.liked_user_id 
                  WHERE l.user_id = :u";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':u' => $userId]);
        return $stmt->fetchAll();
    }

    public function getSentSignals($userId)
    {
        $query = "SELECT p.* FROM profiles p 
              JOIN likes l ON p.user_id = l.liked_user_id 
              WHERE l.user_id = :u";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':u' => $userId]);
        return $stmt->fetchAll();
    }

    public function getMutualMatches($userId)
    {
        $query = "SELECT p.* FROM profiles p
              INNER JOIN likes l1 ON p.user_id = l1.liked_user_id
              WHERE l1.user_id = :u 
              AND p.user_id IN (SELECT user_id FROM likes WHERE liked_user_id = :u)";

        $stmt = $this->db->prepare($query);
        $stmt->execute([':u' => $userId]);
        return $stmt->fetchAll();
    }

    public function getReceivedSignals($userId)
    {
        $query = "SELECT p.* FROM profiles p 
              INNER JOIN likes l ON p.user_id = l.user_id 
              WHERE l.liked_user_id = :u 
              AND l.user_id NOT IN (
                  SELECT liked_user_id FROM likes WHERE user_id = :u
              )";

        $stmt = $this->db->prepare($query);
        $stmt->execute([':u' => $userId]);
        return $stmt->fetchAll();
    }

    public function getReceivedCount($userId)
    {
        $query = "SELECT COUNT(*) FROM likes WHERE liked_user_id = :u 
              AND user_id NOT IN (SELECT liked_user_id FROM likes WHERE user_id = :u)";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':u' => $userId]);
        return $stmt->fetchColumn();
    }

    public function removeLike($userId, $likedUserId)
    {
        $query = "DELETE FROM likes WHERE user_id = :user_id AND liked_user_id = :liked_id";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([
            ':user_id' => $userId,
            ':liked_id' => $likedUserId
        ]);
    }

    public function hasLiked(int $senderId, int $receiverId): bool
    {
        $query = "SELECT COUNT(*) FROM likes WHERE user_id = :sender AND liked_user_id = :receiver";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':sender' => $senderId, ':receiver' => $receiverId]);
        return $stmt->fetchColumn() > 0;
    }
}
