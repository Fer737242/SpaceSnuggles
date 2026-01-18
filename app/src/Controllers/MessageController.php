<?php

namespace App\Controllers;

use App\Data\MessageRepositoryInterface;

class MessageController
{
    private $messageRepo;
    public function __construct(MessageRepositoryInterface $messageRepo)
    {
        $this->messageRepo = $messageRepo;
    }
    public function index()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
        $userId = $_SESSION['user_id'];
        $conversations = $this->messageRepo->getInboxConversations($userId);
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
        $otherUserId = (int)$vars['id'];
        $messages = $this->messageRepo->getConversation($userId, $otherUserId);
        require __DIR__ . '/../Views/chat.php';
    }

    public function send($vars)
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
        $userId = $_SESSION['user_id'];
        $receiverId = (int)$vars['id'];
        $content = trim($_POST['content'] ?? '');
        if (!empty($content)) {
            $this->messageRepo->sendMessage($userId, $receiverId, $content);
        }
        header("Location: /messages/$receiverId");
        exit;
    }
}