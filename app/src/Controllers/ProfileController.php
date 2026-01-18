<?php

namespace App\Controllers;

use App\Repositories\ProfileRepositoryInterface;

class ProfileController
{
    private $profileRepository;

    public function __construct(ProfileRepositoryInterface $profileRepository)
    {
        $this->profileRepository = $profileRepository;
    }

    public function show()
    {
        if (session_status() === PHP_SESSION_NONE);

        if (!isset($_SESSION['user_id'])) {
            header("Location: /login");
            exit();
        }
        $profile = $this->profileRepository->getByUserId($_SESSION['user_id']);
        require __DIR__ . '/../Views/profile.php';
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (session_status() === PHP_SESSION_NONE);
            if (!isset($_POST['csrf_token']) || !\App\Security\CsrfToken::validate($_POST['csrf_token'])) {
                header('Location: /profile?error=invalid_token');
                exit;
            }
            $userId = $_SESSION['user_id'];
            $data = [
                'user_id' => $userId,
                'first_name' => $_POST['first_name'] ?? '',
                'last_name' => $_POST['last_name'] ?? '',
                'species' => $_POST['species'] ?? '',
                'planet' => $_POST['planet'] ?? '',
                'bio' => $_POST['bio'] ?? '',
                'birth_date' => $_POST['birth_date'] ?? null
            ];
            if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = __DIR__ . '/../../public/uploads/';
                $fileName = time() . '_' . basename($_FILES['profile_picture']['name']);
                $targetPath = $uploadDir . $fileName;

                if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $targetPath)) {
                    $data['profile_picture'] = $fileName;
                }
            }
            $this->profileRepository->save($data);
            $_SESSION['user_name'] = $data['first_name'];
            header("Location: /profile?updated=true");
            exit();
        }
    }
}
