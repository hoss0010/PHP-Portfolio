<?php

namespace App\Controllers;

use App\Repositories\UserRepositoryInterface;
use App\Services\AuthService;
use App\Models\User;
use Framework\Request;
use Framework\Response;
use Framework\ResponseFactory;

class UserController
{
    private ResponseFactory $responseFactory;

    private UserRepositoryInterface $UserRepository;

    private AuthService $authService;

    public function __construct(
        ResponseFactory $responseFactory,
        UserRepositoryInterface $userRepository,
        AuthService $authService
    ) {
        $this->responseFactory = $responseFactory;
        $this->UserRepository = $userRepository;
        $this->authService = $authService;
    }

    public function loginForm(Request $request): Response
    {
        return $this->responseFactory->view('login/login.html.twig');
    }

    public function login(Request $request): Response
    {
        $identifier = $request->get('identifier');
        $password   = $request->get('password');

        $errors = [];
        if ($identifier === null || trim($identifier) === '') {
            $errors['identifier'] = "Email or username is required.";
        }

        if ($password === null || trim($password) === '') {
            $errors['password'] = "Password is required.";
        }

        if (empty($errors)) {
            assert(is_string($identifier));
            assert(is_string($password));

            $user = $this->authService->loginWithCredentials($identifier, $password, $request->session);
            if (!$user) {
                $errors['general'] = "Invalid email or password.";
            }
        }


        if (!empty($errors)) {
            return $this->responseFactory->view('login/login.html.twig', [
                'errors'     => $errors,
                'identifier' => $identifier
            ]);
        }

        return $this->responseFactory->redirect('/');
    }

    public function logout(Request $request): Response
    {
        $this->authService->logout($request->session);
        return $this->responseFactory->redirect('/login');
    }

    public function loginAsGuest(Request $request): Response
    {
        $user = $this->authService->loginWithCredentials(
            'guest',
            'guest',
            $request->session
        );

        if (!$user) {
            return $this->responseFactory->view('login/login.html.twig', [
                'errors' => [
                    'general' => 'Guest account is not active.'
                ]
            ]);
        }

        return $this->responseFactory->redirect('/');
    }
    public function registerForm(Request $request): Response
    {
        return $this->responseFactory->view('register.html.twig');
    }
    public function register(Request $request): Response
    {
        $firstname = trim((string)$request->get('firstname'));
        $lastname = trim((string)$request->get('lastname'));
        $username = trim((string)$request->get('username'));
        $email = trim((string)$request->get('email'));
        $password = (string)$request->get('password');
        $confirmPassword = (string)$request->get('confirmpassword');

        $errors = [];

        if ($firstname === '') {
            $errors['firstname'] = 'First name is required.';
        }

        if ($lastname === '') {
            $errors['lastname'] = 'Last name is required.';
        }

        if ($username === '') {
            $errors['username'] = 'Username is required.';
        }

        if ($email === '') {
            $errors['email'] = 'Email is required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Invalid email address.';
        }

        if ($password === '') {
            $errors['password'] = 'Password is required.';
        } else {
            if (strlen($password) < 8) {
                $errors['password'] = 'Password must be at least 8 characters.';
            }

            if (!preg_match('/[A-Z]/', $password)) {
                $errors['password'] = 'Password must contain at least one uppercase letter.';
            }

            if (!preg_match('/[a-z]/', $password)) {
                $errors['password'] = 'Password must contain at least one lowercase letter.';
            }

            if (!preg_match('/[0-9]/', $password)) {
                $errors['password'] = 'Password must contain at least one number.';
            }

            if (!preg_match('/[^a-zA-Z0-9]/', $password)) {
                $errors['password'] = 'Password must contain at least one special character.';
            }
        }

        if ($confirmPassword === '') {
            $errors['confirmpassword'] = 'Please confirm your password.';
        } elseif ($password !== $confirmPassword) {
            $errors['confirmpassword'] = 'Passwords do not match.';
        }

        if ($this->UserRepository->findByEmail($email)) {
            $errors['email'] = 'Email already exists.';
        }

        if ($this->UserRepository->findByUsername($username)) {
            $errors['username'] = 'Username already exists.';
        }

        if (!empty($errors)) {
            return $this->responseFactory->view('register.html.twig', [
                'errors' => $errors,
                'user' => [
                    'firstname' => $firstname,
                    'lastname' => $lastname,
                    'username' => $username,
                    'email' => $email,
                ]
            ]);
        }

        $user = new User();

        $user->firstname = $firstname;
        $user->lastname = $lastname;
        $user->username = $username;
        $user->email = $email;
        $user->password = password_hash($password, PASSWORD_DEFAULT);
        $user->role = 'guest';

        $this->UserRepository->store($user);

        return $this->responseFactory->redirect('/login');
    }
}
