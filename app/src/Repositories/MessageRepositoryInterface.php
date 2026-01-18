<?php

namespace App\Repositories;

interface MessageRepositoryInterface
{
    public function sendMessage(int $senderId, int $receiverId, string $content): bool;
    public function getConversation(int $userId, int $otherUserId): array;
    public function getInboxConversations(int $userId): array;
}
