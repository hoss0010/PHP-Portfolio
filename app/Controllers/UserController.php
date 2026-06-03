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

        return $this->responseFactory->redirect('/home');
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
}
