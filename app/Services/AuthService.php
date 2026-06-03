<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\UserRepository;
use Framework\Session;

class AuthService
{
    private UserRepository $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function loginWithCredentials(string $identifier, string $password, Session $session): User|false
    {
        $user = $this->userRepository->findByEmail($identifier);

        if (!$user) {
            $user = $this->userRepository->findByUsername($identifier);
        }

        if (!$user) {
            return false;
        }

        if (!password_verify($password, $user->password)) {
            return false;
        }

        $session->destroy();
        $session->set('user_id', $user->id);
        return $user;
    }


    public function validateUser(int $userId): ?User
    {
        return $this->userRepository->findById($userId);
    }

    public function logout(Session $session): void
    {
        $session->destroy();
    }
}
