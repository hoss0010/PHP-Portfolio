<?php

namespace Unit\Controllers;

use App\Controllers\HomeController;
use Framework\Request;
use Framework\Response;
use Framework\ResponseFactory;
use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

#[AllowMockObjectsWithoutExpectations]
class HomeControllerTest extends TestCase
{
    private ResponseFactory&MockObject $responseFactory;

    private HomeController $controller;

    protected function setUp(): void
    {
        parent::setUp();

        $this->responseFactory = $this->createMock(ResponseFactory::class);

        $this->controller = new HomeController(
            $this->responseFactory
        );
    }

    public function testProfileReturnsProfileView(): void
    {
        // Arrange
        $expectedResponse = $this->createMock(Response::class);

        $this->responseFactory
            ->expects($this->once())
            ->method('view')
            ->with('profile.html.twig')
            ->willReturn($expectedResponse);

        // Act
        $response = $this->controller->profile();

        // Assert
        $this->assertSame($expectedResponse, $response);
    }

    public function testAboutReturnsAboutViewWithUser(): void
    {
        // Arrange
        $request = $this->createMock(Request::class);

        $user = new \stdClass();
        $user->id = 1;
        $user->username = 'testuser';

        $expectedResponse = $this->createMock(Response::class);

        $request
            ->expects($this->once())
            ->method('getAttribute')
            ->with('user')
            ->willReturn($user);

        $this->responseFactory
            ->expects($this->once())
            ->method('view')
            ->with(
                'aboutMe.html.twig',
                [
                    'user' => $user
                ]
            )
            ->willReturn($expectedResponse);

        // Act
        $response = $this->controller->about($request);

        // Assert
        $this->assertSame($expectedResponse, $response);
    }
}