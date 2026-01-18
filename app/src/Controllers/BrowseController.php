<?php

namespace App\Controllers;

use App\Data\ProfileRepository;

require_once __DIR__ . '/../data/ProfileRepository.php';

class BrowseController
{
    private $profileRepo;

    public function __construct()
    {
        $this->profileRepo = new ProfileRepository();
    }

    public function index()
    {
        if (!isset($_SESSION['user_id'])) {
            header("Location: /login");
            exit();
        }
        $selectedSpecies = $_GET['species'] ?? '';
        $selectedPlanet = $_GET['planet'] ?? '';
        $attributes = $this->profileRepo->getUniqueAttributes();
        $aliens = $this->profileRepo->filter($_SESSION['user_id'], $selectedSpecies, $selectedPlanet);
        require __DIR__ . '/../Views/browse.php';
    }

    public function viewAlien($vars)
    {
        $alienId = $vars['id'];
        $alien = $this->profileRepo->getByUserId($alienId);

        if (!$alien) {
            echo "This lifeform does not exist in our database.";
            return;
        }

        require __DIR__ . '/../Views/alien-details.php';
    }
}