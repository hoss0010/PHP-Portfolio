<?php

namespace App\Controllers;

use Framework\Request;
use Framework\Response;
use Framework\ResponseFactory;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Error\SyntaxError;

class HomeController
{
    private ResponseFactory $responseFactory;

    public function __construct(ResponseFactory $responseFactory)
    {
        $this->responseFactory = $responseFactory;
    }

    public function profile(): Response
    {
        return $this->responseFactory->view("profile.html.twig");
    }
    public function about(Request $request): Response
    {
        $user = $request->getAttribute('user');

        return $this->responseFactory->view("aboutMe.html.twig", [
            'user' => $user
        ]);
    }
}
