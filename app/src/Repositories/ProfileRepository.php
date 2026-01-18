<?php

namespace App\Repositories;

use PDO;

require_once 'Database.php';

class ProfileRepository implements ProfileRepositoryInterface
{
    private $db;

    public function __construct()
    {
        $database = new \Database();
        $this->db = $database->getConnection();
    }

    public function getByUserId($user_id)
    {
        $query = "SELECT * FROM profiles WHERE user_id = :user_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function save($profile)
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM profiles WHERE user_id = :id");
        $stmt->execute([':id' => $profile['user_id']]);
        $exists = $stmt->fetchColumn() > 0;
        if ($exists) {
            $sql = "UPDATE profiles 
                    SET first_name = :first_name, 
                        last_name = :last_name, 
                        species = :species, 
                        planet = :planet, 
                        bio = :bio,
                        profile_picture = :profile_picture,
                        birth_date = :birth_date  
                    WHERE user_id = :user_id";
        } else {
            $sql = "INSERT INTO profiles 
                    (user_id, first_name, last_name, species, planet, bio, profile_picture, birth_date) 
                    VALUES 
                    (:user_id, :first_name, :last_name, :species, :planet, :bio, :profile_picture, :birth_date)";
        }
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':user_id'       => $profile['user_id'],
            ':first_name'    => $profile['first_name'],
            ':last_name'     => $profile['last_name'],
            ':species'       => $profile['species'],
            ':planet'        => $profile['planet'],
            ':bio'           => $profile['bio'],
            ':profile_picture' => $profile['profile_picture'] ?? 'default.png',
            ':birth_date'    => !empty($profile['birth_date']) ? $profile['birth_date'] : null
        ]);
    }

    public function getAllExcept($userId)
    {
        // join with the user table just in case need the email later
        $query = "SELECT * FROM profiles WHERE user_id != :user_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getUniqueAttributes()
    {
        $species = $this->db->query("SELECT DISTINCT species FROM profiles WHERE species IS NOT NULL")->fetchAll(PDO::FETCH_COLUMN);
        $planets = $this->db->query("SELECT DISTINCT planet FROM profiles WHERE planet IS NOT NULL")->fetchAll(PDO::FETCH_COLUMN);

        return ['species' => $species, 'planets' => $planets];
    }
    public function filter($userId, $species = '', $planet = '')
    {
        $sql = "SELECT * FROM profiles WHERE user_id != :user_id";
        $params = [':user_id' => $userId];
        if (!empty($species)) {
            $sql .= " AND species = :species";
            $params[':species'] = $species;
        }
        if (!empty($planet)) {
            $sql .= " AND planet = :planet";
            $params[':planet'] = $planet;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}
