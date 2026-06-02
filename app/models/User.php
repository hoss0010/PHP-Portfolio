<?php

namespace App\models;

class User
{
    public int $id;
    public string $firstname;
    public string $lastname;
    public string $username;
    public string $email;
    public string $password;
    public string $role = 'guest';
}
