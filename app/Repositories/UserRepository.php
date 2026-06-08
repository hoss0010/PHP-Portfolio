<?php

namespace App\Repositories;

use Framework\Database;
use App\Models\User;

class UserRepository implements UserRepositoryInterface
{
    private Database $database;

    public function __construct(Database $database)
    {
        $this->database = $database;
    }

    public function findById(int $id): ?User
    {
        $row = $this->database->run(
            "SELECT * FROM users WHERE id = :id",
            ["id" => $id]
        )->fetch();

        if (!$row) {
            return null;
        }

        return $this->fromDbRow($row);
    }

    public function findByEmail(string $email): ?User
    {
        $row = $this->database->run(
            "SELECT * FROM users WHERE email = :email",
            ["email" => $email]
        )->fetch();

        if (!$row) {
            return null;
        }

        return $this->fromDbRow($row);
    }

    public function findByUsername(string $username): ?User
    {
        $row = $this->database->run(
            "SELECT * FROM users WHERE username = :username",
            ["username" => $username]
        )->fetch();

        if (!$row) {
            return null;
        }

        return $this->fromDbRow($row);
    }
    public function store(User $user): void
    {
        $this->database->run(
            "INSERT INTO users (firstname, lastname, username, email, password, role) VALUES (
                                                                                 :firstname,
                                                                                 :lastname,
                                                                                 :username,
                                                                                 :email,
                                                                                 :password,
                                                                                 :role
                                                                                 )",
            [
                'firstname' => $user->firstname,
                'lastname'  => $user->lastname,
                'username'  => $user->username,
                'email'     => $user->email,
                'password'  => $user->password,
                'role'      => $user->role,
            ]
        );
    }

    /**
     * @param mixed $row
     * @return User
     */
    private function fromDbRow(mixed $row): User
    {

        $user = new User();
        $user->id        = $row->id;
        $user->firstname = $row->firstname;
        $user->lastname  = $row->lastname;
        $user->username  = $row->username;
        $user->email     = $row->email;
        $user->password  = $row->password;
        $user->role      = $row->role;
        return $user;
    }
}
