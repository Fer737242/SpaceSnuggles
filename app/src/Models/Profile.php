<?php

namespace App\Models;

class Profile
{
    public $user_id;
    public $first_name;
    public $last_name;
    public $species;
    public $planet;
    public $bio;
    public $profile_picture;

    public function __construct($user_id, $first_name, $last_name, $species, $planet, $bio, $profile_picture = null)
    {
        $this->user_id = $user_id;
        $this->first_name = $first_name;
        $this->last_name = $last_name;
        $this->species = $species;
        $this->planet = $planet;
        $this->bio = $bio;
        $this->profile_picture = $profile_picture;
    }
}