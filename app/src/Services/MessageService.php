<?php

namespace App\Services;

use App\Repositories\MessageRepository;

class MessageService
{
    private $messageRepo;

    public function __construct(MessageRepository $messageRepo)
    {
        $this->messageRepo = $messageRepo;
    }

    public function getMyMatches(int $userId): array
    {
        return $this->messageRepo->getMatchesWithLastMessage($userId);
    }

    public function getConversation(int $userId, int $partnerId): array
    {
        return $this->messageRepo->getConversation($userId, $partnerId);
    }

    public function sendMessage(int $senderId, int $receiverId, string $content): bool
    {
        $cleanContent = trim($content);
        if (empty($cleanContent)) {
            return false;
        }
        return $this->messageRepo->sendMessage($senderId, $receiverId, $cleanContent);
    }
}
