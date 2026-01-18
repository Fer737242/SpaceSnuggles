<?php

namespace App\Controllers;

use App\Data\ProfileRepositoryInterface;

class ProfileController
{
    private $profileRepository;

    public function __construct(ProfileRepositoryInterface $profileRepository)
    {
        $this->profileRepository = $profileRepository;
    }

    public function show()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();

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
            if (session_status() === PHP_SESSION_NONE) session_start();
            $userId = $_SESSION['user_id'];

            // Gather Form Data
            $data = [
                'user_id' => $userId,
                'first_name' => $_POST['first_name'] ?? '',
                'last_name' => $_POST['last_name'] ?? '',
                'species' => $_POST['species'] ?? '',
                'planet' => $_POST['planet'] ?? '',
                'bio' => $_POST['bio'] ?? ''
            ];

            // Handle Profile Picture Upload if one exists
            if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = __DIR__ . '/../../public/uploads/';
                $fileName = time() . '_' . basename($_FILES['profile_picture']['name']);
                $targetPath = $uploadDir . $fileName;

                if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $targetPath)) {
                    $data['profile_picture'] = $fileName;
                }
            }

            // Save via our Interface-bound Repository
            $this->profileRepository->save($data);

            // Update the session name immediately so the Header reflects the change
            $_SESSION['user_name'] = $data['first_name'];

            header("Location: /profile?updated=true");
            exit();
        }
    }
}