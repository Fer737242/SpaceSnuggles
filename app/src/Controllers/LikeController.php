<?php

namespace App\Controllers;

use App\Repositories\LikeRepositoryInterface;

class LikeController
{
    private $likeRepo;

    public function __construct(LikeRepositoryInterface $likeRepo)
    {
        $this->likeRepo = $likeRepo;
    }

    public function sendSignal($vars)
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
        if (!isset($_POST['csrf_token']) || !\App\Security\CsrfToken::validate($_POST['csrf_token'])) {
            header('Location: /browse?error=invalid_token');
            exit;
        }

        $userId = $_SESSION['user_id'];
        $targetUserId = $vars['id'];
        $this->likeRepo->addLike($userId, $targetUserId);
        $source = $_POST['source'] ?? '';
        if ($source === 'details') {
            header("Location: /view-profile/$targetUserId?liked=true");
        } else {
            header('Location: /browse?liked=true#browse');
        }
        exit;
    }

    public function unlike($vars)
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
        if (!isset($_POST['csrf_token']) || !\App\Security\CsrfToken::validate($_POST['csrf_token'])) {
            header('Location: /matches?error=invalid_token');
            exit;
        }
        $userId = $_SESSION['user_id'];
        $likedUserId = $vars['id'];
        $this->likeRepo->removeLike($userId, $likedUserId);
        header('Location: /matches?unliked=true#signals');
        exit;
    }

    public function myMatches()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
        $userId = $_SESSION['user_id'];
        $mutualMatches = $this->likeRepo->getMutualMatches($userId);
        $sentSignals = $this->likeRepo->getSentSignals($userId);
        $receivedSignals = $this->likeRepo->getReceivedSignals($userId);
        require __DIR__ . '/../Views/matches.php';
    }
}
