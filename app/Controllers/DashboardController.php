<?php

namespace App\Controllers;

use App\models\Dashboard;
use App\Repositories\DashboardRepositoryInterface;
use Framework\Request;
use Framework\Response;
use Framework\ResponseFactory;

class DashboardController
{
    private ResponseFactory $responseFactory;
    private DashboardRepositoryInterface $dashboardRepository;

    public function __construct(
        ResponseFactory $responseFactory,
        DashboardRepositoryInterface $dashboardRepository
    ) {
        $this->responseFactory = $responseFactory;
        $this->dashboardRepository = $dashboardRepository;
    }
    public function dashboard(): Response
    {
        $dashboard = $this->dashboardRepository->all();
        return $this->responseFactory->view("/dashboard/dashboard.html.twig", ["dashboard" => $dashboard]);
    }
    public function create(): Response
    {
        return $this->responseFactory->view("/dashboard/create.html.twig");
    }
    public function store(Request $request): Response
    {
        $semester = (int)$request->get('semester');
        $course = (string)$request->get('course');
        $exam = (string)$request->get('exam');
        $EC = (float)$request->get('EC');
        $grade = (string)$request->get('grade');

        $dashboard = new Dashboard();
        $dashboard->semester = $semester;
        $dashboard->course = $course;
        $dashboard->exam = $exam;
        $dashboard->EC = $EC;
        $dashboard->grade = $grade;

        return $this->responseFactory->view("/dashboard/dashboard.html.twig", ["dashboard" => $dashboard]);
    }
    public function show(Request $request): Response
    {
        $dashboardId = (int)$request->get('id');
        $dashboard = $this->dashboardRepository->find($dashboardId);

        if ($dashboard === null) {
            return $this->responseFactory->notFound();
        }
        return $this->responseFactory->view("/dashboard/show.html.twig", ["dashboard" => $dashboard]);
    }
}
