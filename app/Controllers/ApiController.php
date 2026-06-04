<?php

namespace App\Controllers;

use App\Repositories\FaqRepositoryInterface;
use App\Repositories\DashboardRepositoryInterface;
use Framework\Request;
use Framework\Response;
use Framework\ResponseFactory;

class ApiController extends ApiBaseController
{
    public function __construct(
        ResponseFactory $responseFactory,
        private DashboardRepositoryInterface $dashboardRepository,
        private FaqRepositoryInterface $faqRepository
    ) {
        parent::__construct($responseFactory);
    }

    public function dashboard(Request $request): Response
    {
        $dashboard = $this->dashboardRepository->all();

        $data = array_map(
            fn($item) => [
                'id' => $item->id,
                'semester' => $item->semester,
                'course' => $item->course,
                'exam' => $item->exam,
                'EC' => $item->EC,
                'grade' => $item->grade,
            ],
            $dashboard
        );

        return $this->apiJson(
            'dashboard',
            $data,
            $request->path,
            total: count($data)
        );
    }
    public function faqs(Request $request): Response
    {
        $faqs = $this->faqRepository->all();

        $data = array_map(
            fn($faq) => [
                'id' => $faq->id,
                'question' => $faq->question,
                'answer' => $faq->answer,
            ],
            $faqs
        );

        return $this->apiJson(
            'faqs',
            $data,
            $request->path,
            total: count($data)
        );
    }
}
