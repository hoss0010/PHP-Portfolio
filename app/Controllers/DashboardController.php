<?php

namespace App\Controllers;

use App\Models\Dashboard;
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
    public function dashboard(Request $request): Response
    {
        $flash = $request->session->getFlash();
        $user = $request->getAttribute('user');
        $dashboard = $this->dashboardRepository->all();

        $totalCourses = $this->dashboardRepository->countCourses();

        $achievedEC = $this->dashboardRepository->achievedEC();

        $totalCredits = $this->dashboardRepository->totalCredits();

        $totalSemesters = $this->dashboardRepository->totalSemesters();

        return $this->responseFactory->view(
            "/dashboard/dashboard.html.twig",
            [
                "user" => $user,
                "dashboard" => $dashboard,
                "totalCourses" => $totalCourses,
                "achievedEC" => $achievedEC,
                "totalCredits" => $totalCredits,
                "totalSemesters" => $totalSemesters,
                "flash" => $flash
            ]
        );
    }
    public function create(Request $request): Response
    {
        $user = $request->getAttribute('user');
        return $this->responseFactory->view(
            "/dashboard/create.html.twig",
            [
                "user" => $user
            ]
        );
    }
    public function store(Request $request): Response
    {
        $semester = (int)$request->get('semester');
        $course = (string)$request->get('course');
        $exam = (string)$request->get('exam');
        $EC = (float)$request->get('EC');
        $grade = (string)$request->get('grade');

        $errors = $this->validateInput($request);

        $dashboard = new Dashboard();
        $dashboard->semester = $semester;
        $dashboard->course = $course;
        $dashboard->exam = $exam;
        $dashboard->EC = $EC;
        $dashboard->grade = $grade;

        if (!empty($errors)) {
            return $this->responseFactory->view(
                "dashboard/create.html.twig",
                [
                    "errors" => $errors,
                    "dashboard" => $dashboard
                ]
            );
        }

        $dashboard = $this->dashboardRepository->insert($dashboard);

        if ($dashboard === null) {
            return $this->responseFactory->internalError();
        }

        $request->session->flash('success', 'Course created successfully.');
        return $this->responseFactory->redirect("/dashboard");
    }
    public function show(Request $request): Response
    {
        $user = $request->getAttribute('user');
        $dashboardId = (int)$request->get('id');
        $dashboard = $this->dashboardRepository->find($dashboardId);

        if ($dashboard === null) {
            return $this->responseFactory->notFound();
        }
        return $this->responseFactory->view("/dashboard/show.html.twig", [
            "user" => $user,
            "dashboard" => $dashboard
        ]);
    }
    public function update(Request $request): Response
    {
        $dashboardId = (int)$request->get('id');
        $dashboard = $this->dashboardRepository->find($dashboardId);
        if ($dashboard === null) {
            return $this->responseFactory->notFound();
        }

        $errors = $this->validateInput($request);

        if (!empty($errors)) {
            return $this->responseFactory->view(
                "dashboard/show.html.twig",
                [
                    "errors" => $errors,
                    "dashboard" => $dashboard
                ]
            );
        }

        $dashboard->semester = (int)$request->get("semester") ?: $dashboard->semester;
        $dashboard->course = $request->get("course") ?: $dashboard->course;
        $dashboard->exam = $request->get("exam") ?: $dashboard->exam;
        $dashboard->EC = (float)$request->get("EC") ?: $dashboard->EC;
        $dashboard->grade = $request->get("grade") ?: $dashboard->grade;

        $dashboardUpdate = $this->dashboardRepository->update($dashboard);
        if ($dashboardUpdate === null) {
            return $this->responseFactory->internalError();
        }

        $request->session->flash('info', 'Course updated successfully.');
        return $this->responseFactory->redirect("/dashboard");
    }
    public function delete(Request $request): Response
    {
        $dashboardId = (int)$request->get('id');
        $dashboard = $this->dashboardRepository->find($dashboardId);
        if ($dashboard === null) {
            return $this->responseFactory->notFound();
        }
        $this->dashboardRepository->delete($dashboard);

        $request->session->flash('danger', 'Course deleted successfully.');
        return $this->responseFactory->redirect("/dashboard");
    }
    /**
     * @return array<string>
     */
    private function validateInput(Request $request): array
    {
        $semester = (int)$request->get('semester');
        $course = (string)$request->get('course');
        $exam = (string)$request->get('exam');
        $EC = (float)$request->get('EC');
        $grade = (string)$request->get('grade');

        $errors = [];
        if ($semester === 0) {
            $errors['semester'] = "Semester is required and cannot be 0.";
        }
        if (trim($course) === '') {
            $errors['course'] = "Course is required.";
        }
        if (trim($exam) === '') {
            $errors['exam'] = "Exam is required.";
        }
        if ($EC === 0.0) {
            $errors['EC'] = "EC is required and cannot be 0.";
        }
        if (trim($grade) === '') {
            $errors['grade'] = "Grade is required.";
        }

        return $errors;
    }
    public function apiView(Request $request): Response
    {
        $user = $request->getAttribute('user');

        return $this->responseFactory->view(
            'dashboard/api-view.html.twig',
            [
                'user' => $user
            ]
        );
    }
}
