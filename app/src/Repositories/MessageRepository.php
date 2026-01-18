<?php

namespace App\Repositories;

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

    public function getMatchesWithLastMessage(int $userId): array
    {
        $sql = "
            SELECT 
                p.user_id, 
                p.first_name, 
                p.last_name, 
                p.profile_picture,
                (
                    SELECT content 
                    FROM messages m 
                    WHERE (m.sender_id = :myId AND m.receiver_id = p.user_id) 
                       OR (m.sender_id = p.user_id AND m.receiver_id = :myId)
                    ORDER BY m.created_at DESC 
                    LIMIT 1
                ) as last_message,
                (
                    SELECT created_at 
                    FROM messages m 
                    WHERE (m.sender_id = :myId AND m.receiver_id = p.user_id) 
                       OR (m.sender_id = p.user_id AND m.receiver_id = :myId)
                    ORDER BY m.created_at DESC 
                    LIMIT 1
                ) as last_activity
            FROM profiles p
            -- JOIN 1: I liked them (Use liked_user_id)
            JOIN likes l_me ON l_me.user_id = :myId AND l_me.liked_user_id = p.user_id
            -- JOIN 2: They liked me (Use liked_user_id)
            JOIN likes l_them ON l_them.user_id = p.user_id AND l_them.liked_user_id = :myId
            
            ORDER BY last_activity DESC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':myId' => $userId]);

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getUnreadConversationsCount(int $userId): int
    {
        $sql = "
            SELECT COUNT(DISTINCT m1.sender_id)
            FROM messages m1
            WHERE m1.receiver_id = :userId
            AND m1.created_at > COALESCE(
                (SELECT MAX(m2.created_at) 
                 FROM messages m2 
                 WHERE m2.sender_id = :userId 
                 AND m2.receiver_id = m1.sender_id),
                '1970-01-01'
            )
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':userId' => $userId]);
        return (int) $stmt->fetchColumn();
    }
}
