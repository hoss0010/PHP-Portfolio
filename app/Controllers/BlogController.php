<?php

namespace App\Controllers;

use Framework\Response;
use Framework\ResponseFactory;
use App\Repositories\BlogRepositoryInterface;

class BlogController
{
    private ResponseFactory $responseFactory;
    private BlogRepositoryInterface $blogRepository;

    public function __construct(
        ResponseFactory $responseFactory,
        BlogRepositoryInterface $blogRepository
    ) {
        $this->responseFactory = $responseFactory;
        $this->blogRepository = $blogRepository;
    }
    public function blog(): Response
    {
        $blogs = $this->blogRepository->all();

        return $this->responseFactory->view(
            "/blog/blog.html.twig",
            [
                "blogs" => $blogs
            ]
        );
    }

    public function create(): Response
    {
        return $this->responseFactory->view("/blog/create.html.twig");
    }
}
