<?php

namespace App\Data;

use PDO;

require_once __DIR__ . '/Database.php';

class MessageRepository implements MessageRepositoryInterface
{
    private $db;

    public function __construct()
    {
        $database = new \Database();
        $this->db = $database->getConnection();
    }

    public function sendMessage(int $senderId, int $receiverId, string $content): bool
    {
        $stmt = $this->db->prepare("
            INSERT INTO messages (sender_id, receiver_id, content) 
            VALUES (:sender, :receiver, :content)
        ");
        return $stmt->execute([
            ':sender' => $senderId,
            ':receiver' => $receiverId,
            ':content' => $content
        ]);
    }

    public function getConversation(int $userId, int $otherUserId): array
    {
        $sql = "
            SELECT m.*, 
                   p.first_name as sender_name 
            FROM messages m
            JOIN user u ON m.sender_id = u.user_id
            LEFT JOIN profiles p ON u.user_id = p.user_id
            WHERE (m.sender_id = :me AND m.receiver_id = :them) 
               OR (m.sender_id = :them AND m.receiver_id = :me)
            ORDER BY m.created_at ASC
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':me' => $userId, ':them' => $otherUserId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getInboxConversations(int $userId): array
    {
        $sql = "
            SELECT DISTINCT 
                u.user_id, 
                p.first_name, 
                p.profile_picture
            FROM messages m
            JOIN user u ON (m.sender_id = u.user_id OR m.receiver_id = u.user_id)
            LEFT JOIN profiles p ON u.user_id = p.user_id
            WHERE (m.sender_id = :me OR m.receiver_id = :me)
            AND u.user_id != :me
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':me' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}