<?php

namespace App\Controllers;

use App\Data\LikeRepository;

require_once __DIR__ . '/../data/LikeRepository.php';

class LikeController
{
    private $likeRepo;

    public function __construct()
    {
        $this->likeRepo = new LikeRepository();
    }

    public function sendSignal($vars)
    {
        if (!isset($_SESSION['user_id'])) {
            header("Location: /login");
            exit();
        }

        $this->likeRepo->addLike($_SESSION['user_id'], $vars['id']);
        header("Location: /matches?liked=1");
        exit();
    }

    public function myMatches()
    {
        if (!isset($_SESSION['user_id'])) {
            header("Location: /login");
            exit();
        }
        $userId = $_SESSION['user_id'];
        $sentSignals = $this->likeRepo->getSentSignals($userId);
        $mutualMatches = $this->likeRepo->getMutualMatches($userId);
        $receivedSignals = $this->likeRepo->getReceivedSignals($userId);
        require __DIR__ . '/../Views/matches.php';
    }
    public function unlike($vars)
    {
        // 1. Get the ID out of the array (FastRoute passes it as ['id' => 'val'])
        $likedUserId = $vars['id'];
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
        $userId = $_SESSION['user_id'];
        $likeRepo = new \App\Data\LikeRepository();
        $likeRepo->removeLike($userId, $likedUserId);
        header('Location: /matches?unliked=true#signals');
        exit;
    }
}