<?php

namespace App\Controllers;

use App\Models\Faq;
use App\Repositories\FaqRepositoryInterface;
use Framework\Response;
use Framework\Request;
use Framework\ResponseFactory;

class FaqController
{
    private ResponseFactory $responseFactory;
    private FaqRepositoryInterface $faqRepository;

    public function __construct(
        ResponseFactory $responseFactory,
        FaqRepositoryInterface $faqRepository,
    ) {
        $this->responseFactory = $responseFactory;
        $this->faqRepository = $faqRepository;
    }
    public function faq(Request $request): Response
    {
        $flash = $request->session->getFlash();
        $user = $request->getAttribute('user');
        $faq = $this->faqRepository->all();
        return $this->responseFactory->view("/faq/faq.html.twig", [
            "user" => $user,
            "faq" => $faq,
            "flash" => $flash
        ]);
    }
    public function create(Request $request): Response
    {
        $user = $request->getAttribute('user');
        return $this->responseFactory->view("/faq/create.html.twig", [
            "user" => $user
        ]);
    }
    public function store(Request $request): Response
    {
        $question = $request->get("question");
        $answer = $request->get("answer");

        $errors = [];
        if ($question === null || trim($question) === '') {
            $errors['question'] = "Question is required.";
            $question = null;
        }
        if ($answer === null || trim($answer) === '') {
            $errors['answer'] = "Answer is required.";
            $question = null;
        }

        $faq = new Faq();
        $faq->question = $question;
        $faq->answer = $answer;

        if (!empty($errors)) {
            return $this->responseFactory->view("faq/create.html.twig", ["errors" => $errors, "faq" => $faq]);
        }
        $faq = $this->faqRepository->insert($faq);

        if ($faq === null) {
            return $this->responseFactory->internalError();
        }

        $request->session->flash('success', 'FAQ created successfully.');
        return $this->responseFactory->redirect("/faq");
    }
    public function show(Request $request): Response
    {
        $user = $request->getAttribute('user');
        $faqId = (int)$request->get('id');
        $faq = $this->faqRepository->find($faqId);

        if ($faq === null) {
            return $this->responseFactory->notFound();
        }

        return $this->responseFactory->view("faq/show.html.twig", [
            "user" => $user,
            "faq" => $faq]);
    }
    public function update(Request $request): Response
    {
        $faqId = (int)$request->get('id');
        $faq = $this->faqRepository->find($faqId);
        if ($faq === null) {
            return $this->responseFactory->notFound();
        }

        $faq->question = $request->get("question") ?: $faq->question;
        $faq->answer = $request->get("answer") ?: $faq->answer;

        $faqUpdate = $this->faqRepository->update($faq);
        if ($faqUpdate === null) {
            return $this->responseFactory->internalError();
        }

        $request->session->flash('info', 'FAQ updated successfully.');
        return $this->responseFactory->redirect("/faq");
    }
    public function delete(Request $request): Response
    {
        $faqId = (int)$request->get('id');
        $faq = $this->faqRepository->find($faqId);
        if ($faq === null) {
            return $this->responseFactory->notFound();
        }
        $this->faqRepository->delete($faq);

        $request->session->flash('danger', 'FAQ deleted successfully.');
        return $this->responseFactory->redirect("/faq");
    }
    public function apiView(Request $request): Response
    {
        $user = $request->getAttribute('user');

        return $this->responseFactory->view(
            '/faq/api-view.html.twig',
            [
                'user' => $user
            ]
        );
    }
}
