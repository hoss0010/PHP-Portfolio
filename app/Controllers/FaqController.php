<?php

namespace App\Controllers;

use App\Repositories\FaqRepositoryInterface;
use Framework\Response;
use Framework\ResponseFactory;

class FaqController
{
    private ResponseFactory $responseFactory;
    private FaqRepositoryInterface $faqRepository;

    public function __construct(
        ResponseFactory $responseFactory,
        FaqRepositoryInterface $faqRepository
    ) {
        $this->responseFactory = $responseFactory;
        $this->faqRepository = $faqRepository;
    }
    public function faq(): Response
    {
        $faq = $this->faqRepository->all();
        return $this->responseFactory->view("/faq/faq.html.twig", ["faq" => $faq]);
    }
    public function create(): Response
    {
        return $this->responseFactory->view("/faq/create.html.twig");
    }
}
