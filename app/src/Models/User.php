<?php

namespace App\Models;

class User
{
    public $id;
    public $email;
    public $password;
    public $role;

    public function __construct($email, $password, $role = 'user')
    {
        $this->email = $email;
        $this->password = $password;
        $this->role = $role;
    }
}