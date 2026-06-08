<?php

namespace Unit\Controllers;

use App\Controllers\UserController;
use App\Models\User;
use App\Repositories\UserRepositoryInterface;
use App\Services\AuthService;
use Framework\Request;
use Framework\Response;
use Framework\ResponseFactory;
use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

#[AllowMockObjectsWithoutExpectations]
class UserControllerTest extends TestCase
{
    private UserRepositoryInterface&MockObject $userRepository;
    private AuthService&MockObject $authService;
    private ResponseFactory&MockObject $responseFactory;

    private UserController $controller;

    protected function setUp(): void
    {
        parent::setUp();

        $this->userRepository = $this->createMock(UserRepositoryInterface::class);
        $this->authService = $this->createMock(AuthService::class);
        $this->responseFactory = $this->createMock(ResponseFactory::class);

        $this->controller = new UserController(
            $this->responseFactory,
            $this->userRepository,
            $this->authService
        );
    }

    public function testLoginFormReturnsLoginView(): void
    {
        // Arrange
        $request = $this->createMock(Request::class);

        $expectedResponse = $this->createMock(Response::class);

        $this->responseFactory
            ->expects($this->once())
            ->method('view')
            ->with('login/login.html.twig')
            ->willReturn($expectedResponse);

        // Act
        $response = $this->controller->loginForm($request);

        // Assert
        $this->assertSame($expectedResponse, $response);
    }

    public function testLoginReturnsErrorsWhenIdentifierMissing(): void
    {
        // Arrange
        $request = new Request(
            'POST',
            '/login',
            [],
            [
                'identifier' => '',
                'password' => 'secret'
            ]
        );

        $expectedResponse = $this->createMock(Response::class);

        $this->responseFactory
            ->expects($this->once())
            ->method('view')
            ->with(
                'login/login.html.twig',
                [
                    'errors' => [
                        'identifier' => 'Email or username is required.'
                    ],
                    'identifier' => ''
                ]
            )
            ->willReturn($expectedResponse);

        // Act
        $response = $this->controller->login($request);

        // Assert
        $this->assertSame($expectedResponse, $response);
    }

    public function testLoginReturnsErrorsWhenPasswordMissing(): void
    {
        // Arrange
        $request = new Request(
            'POST',
            '/login',
            [],
            [
                'identifier' => 'john',
                'password' => ''
            ]
        );

        $expectedResponse = $this->createMock(Response::class);

        $this->responseFactory
            ->expects($this->once())
            ->method('view')
            ->with(
                'login/login.html.twig',
                [
                    'errors' => [
                        'password' => 'Password is required.'
                    ],
                    'identifier' => 'john'
                ]
            )
            ->willReturn($expectedResponse);

        // Act
        $response = $this->controller->login($request);

        // Assert
        $this->assertSame($expectedResponse, $response);
    }

    public function testLoginReturnsErrorsWhenCredentialsInvalid(): void
    {
        // Arrange
        $request = new Request(
            'POST',
            '/login',
            [],
            [
                'identifier' => 'john',
                'password' => 'wrong'
            ]
        );

        $this->authService
            ->expects($this->once())
            ->method('loginWithCredentials')
            ->willReturn(false);

        $expectedResponse = $this->createMock(Response::class);

        $this->responseFactory
            ->expects($this->once())
            ->method('view')
            ->with(
                'login/login.html.twig',
                [
                    'errors' => [
                        'general' => 'Invalid email or password.'
                    ],
                    'identifier' => 'john'
                ]
            )
            ->willReturn($expectedResponse);

        // Act
        $response = $this->controller->login($request);

        // Assert
        $this->assertSame($expectedResponse, $response);
    }

    public function testLoginRedirectsWhenCredentialsValid(): void
    {
        // Arrange
        $user = new User();
        $user->id = 1;
        $user->username = 'john';

        $request = new Request(
            'POST',
            '/login',
            [],
            [
                'identifier' => 'john',
                'password' => 'secret'
            ]
        );

        $this->authService
            ->expects($this->once())
            ->method('loginWithCredentials')
            ->willReturn($user);

        $expectedResponse = $this->createMock(Response::class);

        $this->responseFactory
            ->expects($this->once())
            ->method('redirect')
            ->with('/')
            ->willReturn($expectedResponse);

        // Act
        $response = $this->controller->login($request);

        // Assert
        $this->assertSame($expectedResponse, $response);
    }

    public function testLogoutLogsOutUserAndRedirects(): void
    {
        // Arrange
        $request = new Request('POST', '/logout', [], []);

        $this->authService
            ->expects($this->once())
            ->method('logout');

        $expectedResponse = $this->createMock(Response::class);

        $this->responseFactory
            ->expects($this->once())
            ->method('redirect')
            ->with('/login')
            ->willReturn($expectedResponse);

        // Act
        $response = $this->controller->logout($request);

        // Assert
        $this->assertSame($expectedResponse, $response);
    }

    public function testLoginAsGuestRedirectsWhenGuestExists(): void
    {
        // Arrange
        $guest = new User();
        $guest->id = 99;
        $guest->username = 'guest';

        $request = new Request('POST', '/guest-login', [], []);

        $this->authService
            ->expects($this->once())
            ->method('loginWithCredentials')
            ->with(
                'guest',
                'guest',
                $request->session
            )
            ->willReturn($guest);

        $expectedResponse = $this->createMock(Response::class);

        $this->responseFactory
            ->expects($this->once())
            ->method('redirect')
            ->with('/')
            ->willReturn($expectedResponse);

        // Act
        $response = $this->controller->loginAsGuest($request);

        // Assert
        $this->assertSame($expectedResponse, $response);
    }

    public function testLoginAsGuestReturnsErrorWhenGuestInactive(): void
    {
        // Arrange
        $request = new Request('POST', '/guest-login', [], []);

        $this->authService
            ->expects($this->once())
            ->method('loginWithCredentials')
            ->willReturn(false);

        $expectedResponse = $this->createMock(Response::class);

        $this->responseFactory
            ->expects($this->once())
            ->method('view')
            ->with(
                'login/login.html.twig',
                [
                    'errors' => [
                        'general' => 'Guest account is not active.'
                    ]
                ]
            )
            ->willReturn($expectedResponse);

        // Act
        $response = $this->controller->loginAsGuest($request);

        // Assert
        $this->assertSame($expectedResponse, $response);
    }
    public function testRegisterFormReturnsView(): void
    {
        $request = $this->createMock(Request::class);

        $expectedResponse = $this->createMock(Response::class);

        $this->responseFactory
            ->expects($this->once())
            ->method('view')
            ->with('register.html.twig')
            ->willReturn($expectedResponse);

        $response = $this->controller->registerForm($request);

        $this->assertSame($expectedResponse, $response);
    }
    public function testRegisterReturnsErrorsWhenFieldsMissing(): void
    {
        $request = new Request(
            'POST',
            '/register',
            [],
            [
                'firstname' => '',
                'lastname' => '',
                'username' => '',
                'email' => '',
                'password' => '',
                'confirmpassword' => ''
            ]
        );

        $expectedResponse = $this->createMock(Response::class);

        $this->responseFactory
            ->expects($this->once())
            ->method('view')
            ->with(
                'register.html.twig',
                $this->callback(function ($data) {
                    return isset($data['errors'])
                        && isset($data['user']);
                })
            )
            ->willReturn($expectedResponse);

        $response = $this->controller->register($request);

        $this->assertSame($expectedResponse, $response);
    }
    public function testRegisterReturnsErrorWhenEmailExists(): void
    {
        $request = new Request(
            'POST',
            '/register',
            [],
            [
                'firstname' => 'John',
                'lastname' => 'Doe',
                'username' => 'johndoe',
                'email' => 'john@test.com',
                'password' => 'Password123!',
                'confirmpassword' => 'Password123!'
            ]
        );

        $this->userRepository
            ->expects($this->once())
            ->method('findByEmail')
            ->willReturn(new User());

        $this->userRepository
            ->expects($this->once())
            ->method('findByUsername')
            ->willReturn(null);

        $expectedResponse = $this->createMock(Response::class);

        $this->responseFactory
            ->expects($this->once())
            ->method('view')
            ->with(
                'register.html.twig',
                $this->callback(function ($data) {
                    return isset($data['errors']['email']);
                })
            )
            ->willReturn($expectedResponse);

        $response = $this->controller->register($request);

        $this->assertSame($expectedResponse, $response);
    }
    public function testRegisterCreatesUserAndRedirects(): void
    {
        $request = new Request(
            'POST',
            '/register',
            [],
            [
                'firstname' => 'John',
                'lastname' => 'Doe',
                'username' => 'johndoe',
                'email' => 'john@test.com',
                'password' => 'Password123!',
                'confirmpassword' => 'Password123!'
            ]
        );

        $this->userRepository
            ->expects($this->once())
            ->method('findByEmail')
            ->willReturn(null);

        $this->userRepository
            ->expects($this->once())
            ->method('findByUsername')
            ->willReturn(null);

        $this->userRepository
            ->expects($this->once())
            ->method('store')
            ->with($this->callback(function ($user) {
                return $user->email === 'john@test.com'
                    && $user->username === 'johndoe';
            }));

        $expectedResponse = $this->createMock(Response::class);

        $this->responseFactory
            ->expects($this->once())
            ->method('redirect')
            ->with('/login')
            ->willReturn($expectedResponse);

        $response = $this->controller->register($request);

        $this->assertSame($expectedResponse, $response);
    }
}
