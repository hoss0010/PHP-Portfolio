<?php

namespace App\Controllers;

use Framework\Response;
use Framework\ResponseFactory;

class BlogController
{
    private ResponseFactory $responseFactory;

    public function __construct(ResponseFactory $responseFactory)
    {
        $this->responseFactory = $responseFactory;
    }
    public function blog(): Response
    {
        return $this->responseFactory->view("/blog/blog.html.twig");
    }
    public function create(): Response
    {
        return $this->responseFactory->view("/blog/create.html.twig");
    }
}
