<?php

namespace App\Controllers;

use App\Models\Blog;
use Framework\Response;
use Framework\Request;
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
    public function blog(Request $request): Response
    {
        $flash = $request->session->getFlash();
        $user = $request->getAttribute('user');
        $blogs = $this->blogRepository->all();

        return $this->responseFactory->view(
            "/blog/blog.html.twig",
            [
                "user" => $user,
                "blogs" => $blogs,
                "flash" => $flash
            ]
        );
    }

    public function create(Request $request): Response
    {
        $user = $request->getAttribute('user');
        return $this->responseFactory->view(
            "/blog/create.html.twig",
            [
                "user" => $user
            ]
        );
    }

    public function store(Request $request): Response
    {
        $title = (string)$request->get('title');
        $description = (string)$request->get('description');
        $image = (string)$request->get('image');
        $category = (string)$request->get('category');
        $publish_date = (string)$request->get('publish_date');

        $errors = $this->validateInput($request);

        $blog = new Blog();
        $blog->title = $title;
        $blog->description = $description;
        $blog->image = $image;
        $blog->category = $category;
        $blog->publish_date = $publish_date;

        if (!empty($errors)) {
            return $this->responseFactory->view(
                "blog/create.html.twig",
                [
                    "errors" => $errors,
                    "blog" => $blog
                ]
            );
        }

        $blog = $this->blogRepository->insert($blog);

        if ($blog === null) {
            return $this->responseFactory->internalError();
        }

        $request->session->flash('success', 'Blog created successfully.');
        return $this->responseFactory->redirect("/blog");
    }
    public function show(Request $request): Response
    {
        $user = $request->getAttribute('user');
        $blogId = (int)$request->get('id');
        $blog = $this->blogRepository->find($blogId);

        if ($blog === null) {
            return $this->responseFactory->notFound();
        }
        return $this->responseFactory->view("/blog/show.html.twig", [
                "user" => $user,
                "blog" => $blog
            ]);
    }
    public function update(Request $request): Response
    {
        $blogId = (int)$request->get('id');
        $blog = $this->blogRepository->find($blogId);
        if ($blog === null) {
            return $this->responseFactory->notFound();
        }

        $errors = $this->validateInput($request);

        if (!empty($errors)) {
            return $this->responseFactory->view(
                "blog/show.html.twig",
                [
                    "errors" => $errors,
                    "blog" => $blog
                ]
            );
        }

        $blog->title = (string)$request->get("title") ?: $blog->title;
        $blog->description = $request->get("description") ?: $blog->description;
        $blog->image = $request->get("image") ?: $blog->image;
        $blog->category = (string)$request->get("category") ?: $blog->category;
        $blog->publish_date = $request->get("publish_date") ?: $blog->publish_date;

        $blogUpdate = $this->blogRepository->update($blog);
        if ($blogUpdate === null) {
            return $this->responseFactory->internalError();
        }
        $request->session->flash('info', 'Blog updated successfully.');
        return $this->responseFactory->redirect("/blog");
    }
    public function delete(Request $request): Response
    {
        $blogId = (int)$request->get('id');
        $blog = $this->blogRepository->find($blogId);
        if ($blog === null) {
            return $this->responseFactory->notFound();
        }
        $this->blogRepository->delete($blog);

        $request->session->flash('danger', 'Blog deleted successfully.');
        return $this->responseFactory->redirect("/blog");
    }
    public function blogpost(Request $request): Response
    {
        $user = $request->getAttribute('user');
        $blogs = $this->blogRepository->all();
        return $this->responseFactory->view("/blog/blogpost.html.twig", [
            "blogs" => $blogs,
            "user" => $user
        ]);
    }
    /**
     * @return array<string>
     */
    private function validateInput(Request $request): array
    {
        $title = (string)$request->get('title');
        $description = (string)$request->get('description');
        $image = (string)$request->get('image');
        $category = (string)$request->get('category');
        $publish_date = (string)$request->get('publish_date');

        $errors = [];
        if (trim($title) === '') {
            $errors['title'] = "Title is required and cannot be 0.";
        }
        if (trim($description) === '') {
            $errors['description'] = "Description is required.";
        }
        if (trim($image) === '') {
            $errors['image'] = "Image is required.";
        }
        if (trim($category) === '') {
            $errors['category'] = "Category required.";
        }
        if (trim($publish_date) === '') {
            $errors['publish_date'] = "Date is required.";
        }

        return $errors;
    }
}
