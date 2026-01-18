<?php

namespace App\Controllers;

use App\Repositories\LikeRepository;
use App\Security\CsrfToken;

class ApiController
{
    private $likeRepo;

    public function __construct(?LikeRepository $likeRepo = null)
    {
        $this->likeRepo = $likeRepo ?? new LikeRepository();
    }

    private function sendJsonResponse($data, $status = 200)
    {
        header('Content-Type: application/json');
        http_response_code($status);
        echo json_encode($data);
        exit;
    }

    public function getMatches()
    {
        if (!isset($_SESSION['user_id'])) {
            $this->sendJsonResponse(['error' => 'Unauthorized'], 401);
        }
        try {
            $userId = (int)$_SESSION['user_id'];
            $matches = $this->likeRepo->getMutualMatches($userId);
            $this->sendJsonResponse(['status' => 'success', 'data' => $matches]);
        } catch (\Exception $e) {
            $this->sendJsonResponse(['error' => 'Failed to retrieve matches'], 500);
        }
    }

    public function postLike($vars)
    {
        if (!isset($_SESSION['user_id'])) {
            $this->sendJsonResponse(['error' => 'Unauthorized'], 401);
        }
        $csrfToken = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
        if (!CsrfToken::validate($csrfToken)) {
            $this->sendJsonResponse(['error' => 'Invalid CSRF token'], 403);
        }
        $targetId = (int)($vars['id'] ?? 0);
        $userId = (int)$_SESSION['user_id'];
        if ($targetId <= 0) {
            $this->sendJsonResponse(['error' => 'Invalid target ID'], 400);
        }
        if ($targetId === $userId) {
            $this->sendJsonResponse(['error' => 'Cannot like yourself'], 400);
        }
        try {
            $this->likeRepo->addLike($userId, $targetId);
            $this->sendJsonResponse(['status' => 'success', 'message' => 'Signal broadcasted']);
        } catch (\Exception $e) {
            $this->sendJsonResponse(['error' => 'Failed to send signal'], 500);
        }
    }

    public function deleteLike($vars)
    {
        if (!isset($_SESSION['user_id'])) {
            $this->sendJsonResponse(['error' => 'Unauthorized'], 401);
        }
        $csrfToken = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
        if (!CsrfToken::validate($csrfToken)) {
            $this->sendJsonResponse(['error' => 'Invalid CSRF token'], 403);
        }
        $targetId = (int)($vars['id'] ?? 0);
        $userId = (int)$_SESSION['user_id'];
        if ($targetId <= 0) {
            $this->sendJsonResponse(['error' => 'Invalid target ID'], 400);
        }
        if ($targetId === $userId) {
            $this->sendJsonResponse(['error' => 'Cannot unlike yourself'], 400);
        }
        try {
            $this->likeRepo->removeLike($userId, $targetId);
            $this->sendJsonResponse(['status' => 'success', 'message' => 'Signal terminated']);
        } catch (\Exception $e) {
            $this->sendJsonResponse(['error' => 'Failed to terminate signal'], 500);
        }
    }
}
