<?php

namespace App\Controllers;

use Framework\Response;
use Framework\ResponseFactory;

class BlogpostController
{
    private ResponseFactory $responseFactory;

    public function __construct(ResponseFactory $responseFactory)
    {
        $this->responseFactory = $responseFactory;
    }
    public function blogpost(): Response
    {
        return $this->responseFactory->view("blogpost.html.twig");
    }
}
