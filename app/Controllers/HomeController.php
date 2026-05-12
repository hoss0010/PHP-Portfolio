<?php

namespace App\Controllers;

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

    public function index(): Response
    {
        return $this->responseFactory->view("home.html.twig");
    }

    public function profile(): Response
    {
        return $this->responseFactory->view("profile.html.twig");
    }

    /**
     */
    public function dashboard(): Response
    {
        return $this->responseFactory->view("dashboard.html.twig");
    }

    public function blog(): Response
    {
        return $this->responseFactory->view("blog.html.twig");
    }

    public function faq(): Response
    {
        return $this->responseFactory->view("faq.html.twig");
    }

    public function blogpost(): Response
    {
        return $this->responseFactory->view("blogpost.html.twig");
    }
}
