<?php

namespace Unit\Controllers;

use App\Controllers\DashboardController;
use App\Models\Dashboard;
use App\Repositories\DashboardRepositoryInterface;
use Framework\Request;
use Framework\Response;
use Framework\ResponseFactory;
use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

#[AllowMockObjectsWithoutExpectations]
class DashboardControllerTest extends TestCase
{
    private DashboardRepositoryInterface&MockObject $dashboardRepository;
    private ResponseFactory&MockObject $responseFactory;

    private DashboardController $controller;

    protected function setUp(): void
    {
        parent::setUp();

        $this->dashboardRepository = $this->createMock(DashboardRepositoryInterface::class);
        $this->responseFactory = $this->createMock(ResponseFactory::class);

        $this->controller = new DashboardController(
            $this->responseFactory,
            $this->dashboardRepository
        );
    }

    public function testDashboardReturnsViewWithData(): void
    {
        $request = new Request('GET', '/dashboard', [], []);

        $dashboards = [new Dashboard(), new Dashboard()];
        $expectedResponse = $this->createMock(Response::class);

        $this->dashboardRepository
            ->expects($this->once())
            ->method('all')
            ->willReturn($dashboards);

        $this->dashboardRepository
            ->expects($this->once())
            ->method('countCourses')
            ->willReturn(10);

        $this->dashboardRepository
            ->expects($this->once())
            ->method('achievedEC')
            ->willReturn(45.0);

        $this->dashboardRepository
            ->expects($this->once())
            ->method('totalCredits')
            ->willReturn(60.0);

        $this->dashboardRepository
            ->expects($this->once())
            ->method('totalSemesters')
            ->willReturn(2);

        $this->responseFactory
            ->expects($this->once())
            ->method('view')
            ->willReturn($expectedResponse);

        $response = $this->controller->dashboard($request);

        $this->assertSame($expectedResponse, $response);
    }

    public function testCreateReturnsView(): void
    {
        $request = new Request('GET', '/dashboard/create', [], []);

        $expectedResponse = $this->createMock(Response::class);

        $this->responseFactory
            ->expects($this->once())
            ->method('view')
            ->with(
                '/dashboard/create.html.twig',
                $this->isArray()
            )
            ->willReturn($expectedResponse);

        $response = $this->controller->create($request);

        $this->assertSame($expectedResponse, $response);
    }

    public function testStoreReturnsValidationErrors(): void
    {
        $request = new Request(
            'POST',
            '/dashboard',
            [],
            [
                'semester' => '0',
                'course' => '',
                'exam' => '',
                'EC' => '0',
                'grade' => ''
            ]
        );

        $expectedResponse = $this->createMock(Response::class);

        $this->responseFactory
            ->expects($this->once())
            ->method('view')
            ->with(
                'dashboard/create.html.twig',
                $this->callback(function ($data) {
                    return isset($data['errors']);
                })
            )
            ->willReturn($expectedResponse);

        $response = $this->controller->store($request);

        $this->assertSame($expectedResponse, $response);
    }

    public function testStoreCreatesDashboardAndRedirects(): void
    {
        $request = new Request(
            'POST',
            '/dashboard',
            [],
            [
                'semester' => '1',
                'course' => 'Programming',
                'exam' => 'Final',
                'EC' => '5',
                'grade' => '8.5'
            ]
        );

        $dashboard = new Dashboard();
        $dashboard->id = 1;

        $expectedResponse = $this->createMock(Response::class);

        $this->dashboardRepository
            ->expects($this->once())
            ->method('insert')
            ->with(
                $this->callback(function ($dashboard) {
                    return $dashboard->semester === 1
                        && $dashboard->course === 'Programming'
                        && $dashboard->exam === 'Final'
                        && $dashboard->EC === 5.0
                        && $dashboard->grade === '8.5';
                })
            )
            ->willReturn($dashboard);

        $this->responseFactory
            ->expects($this->once())
            ->method('redirect')
            ->with('/dashboard')
            ->willReturn($expectedResponse);

        $response = $this->controller->store($request);

        $this->assertSame($expectedResponse, $response);
    }

    public function testShowReturnsNotFoundWhenDashboardDoesNotExist(): void
    {
        $request = new Request(
            'GET',
            '/dashboard/99',
            [],
            ['id' => '99']
        );

        $expectedResponse = $this->createMock(Response::class);

        $this->dashboardRepository
            ->expects($this->once())
            ->method('find')
            ->with(99)
            ->willReturn(null);

        $this->responseFactory
            ->expects($this->once())
            ->method('notFound')
            ->willReturn($expectedResponse);

        $response = $this->controller->show($request);

        $this->assertSame($expectedResponse, $response);
    }

    public function testShowReturnsViewWhenDashboardExists(): void
    {
        $request = new Request(
            'GET',
            '/dashboard/1',
            [],
            ['id' => '1']
        );

        $dashboard = new Dashboard();
        $dashboard->id = 1;

        $expectedResponse = $this->createMock(Response::class);

        $this->dashboardRepository
            ->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($dashboard);

        $this->responseFactory
            ->expects($this->once())
            ->method('view')
            ->willReturn($expectedResponse);

        $response = $this->controller->show($request);

        $this->assertSame($expectedResponse, $response);
    }

    public function testUpdateReturnsNotFoundWhenDashboardDoesNotExist(): void
    {
        $request = new Request(
            'POST',
            '/dashboard/update',
            [],
            ['id' => '99']
        );

        $expectedResponse = $this->createMock(Response::class);

        $this->dashboardRepository
            ->expects($this->once())
            ->method('find')
            ->with(99)
            ->willReturn(null);

        $this->responseFactory
            ->expects($this->once())
            ->method('notFound')
            ->willReturn($expectedResponse);

        $response = $this->controller->update($request);

        $this->assertSame($expectedResponse, $response);
    }

    public function testDeleteReturnsNotFoundWhenDashboardDoesNotExist(): void
    {
        $request = new Request(
            'POST',
            '/dashboard/delete',
            [],
            ['id' => '99']
        );

        $expectedResponse = $this->createMock(Response::class);

        $this->dashboardRepository
            ->expects($this->once())
            ->method('find')
            ->with(99)
            ->willReturn(null);

        $this->responseFactory
            ->expects($this->once())
            ->method('notFound')
            ->willReturn($expectedResponse);

        $response = $this->controller->delete($request);

        $this->assertSame($expectedResponse, $response);
    }
}
