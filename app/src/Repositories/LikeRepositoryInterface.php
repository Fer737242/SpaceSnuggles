<?php

namespace App\Repositories;

interface LikeRepositoryInterface
{
    public function addLike($userId, $likedUserId);
    public function getLikesByUser($userId);
    public function getSentSignals($userId);
    public function getMutualMatches($userId);
    public function getReceivedSignals($userId);
    public function getReceivedCount($userId);
    public function removeLike($userId, $likedUserId);
    public function hasLiked(int $senderId, int $receiverId): bool;
}
