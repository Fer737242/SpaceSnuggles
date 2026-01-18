<?php

namespace App\Controllers;

use App\Services\MessageService;

class MessageController
{
    private $messageService;

    public function __construct(MessageService $messageService)
    {
        $this->messageService = $messageService;
    }

    public function index()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();

        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
        $userId = $_SESSION['user_id'];
        $conversations = $this->messageService->getMyMatches($userId);
        require __DIR__ . '/../Views/inbox.php';
    }

    public function chat($vars)
    {
        if (session_status() === PHP_SESSION_NONE) session_start();

        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
        $userId = $_SESSION['user_id'];
        $otherUserId = (int) $vars['id'];
        $messages = $this->messageService->getConversation($userId, $otherUserId);
        require __DIR__ . '/../Views/chat.php';
    }

    public function send($vars)
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!isset($_POST['csrf_token']) || !\App\Security\CsrfToken::validate($_POST['csrf_token'])) {
                header('Location: /messages?error=invalid_token');
                exit;
            }
            $senderId = $_SESSION['user_id'];
            $receiverId = (int) $vars['id'];
            $content = $_POST['content'] ?? '';
            $this->messageService->sendMessage($senderId, $receiverId, $content);
            header("Location: /messages/$receiverId");
            exit;
        }
    }
}