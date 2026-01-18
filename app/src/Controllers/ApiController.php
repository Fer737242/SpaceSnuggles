<?php

namespace App\Controllers;

use App\Data\LikeRepository;

class ApiController
{
    private $likeRepo;

    public function __construct()
    {
        $this->likeRepo = new LikeRepository();
    }

    private function sendJsonResponse($data, $status = 200)
    {
        header('Content-Type: application/json');
        http_response_code($status);
        echo json_encode($data);
        exit;
    }

    // GET: /api/matches
    public function getMatches()
    {
        if (!isset($_SESSION['user_id'])) $this->sendJsonResponse(['error' => 'Unauthorized'], 401);

        $matches = $this->likeRepo->getMutualMatches($_SESSION['user_id']);
        $this->sendJsonResponse(['status' => 'success', 'data' => $matches]);
    }

    // POST: /api/like/{id}
    public function postLike($vars)
    {
        if (!isset($_SESSION['user_id'])) $this->sendJsonResponse(['error' => 'Unauthorized'], 401);

        $targetId = $vars['id'];
        $this->likeRepo->addLike($_SESSION['user_id'], $targetId);
        $this->sendJsonResponse(['status' => 'success', 'message' => 'Signal broadcasted']);
    }

    // DELETE: /api/unlike/{id}
    public function deleteLike($vars)
    {
        if (!isset($_SESSION['user_id'])) $this->sendJsonResponse(['error' => 'Unauthorized'], 401);

        $targetId = $vars['id'];
        $this->likeRepo->removeLike($_SESSION['user_id'], $targetId);
        $this->sendJsonResponse(['status' => 'success', 'message' => 'Signal terminated']);
    }
}