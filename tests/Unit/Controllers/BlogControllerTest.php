<?php

namespace Unit\Controllers;

use App\Controllers\BlogController;
use App\Models\Blog;
use App\Repositories\BlogRepositoryInterface;
use Framework\Request;
use Framework\Response;
use Framework\ResponseFactory;
use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

#[AllowMockObjectsWithoutExpectations]
class BlogControllerTest extends TestCase
{
    private BlogRepositoryInterface&MockObject $blogRepository;
    private ResponseFactory&MockObject $responseFactory;

    private BlogController $controller;

    protected function setUp(): void
    {
        parent::setUp();

        $this->blogRepository = $this->createMock(BlogRepositoryInterface::class);
        $this->responseFactory = $this->createMock(ResponseFactory::class);

        $this->controller = new BlogController(
            $this->responseFactory,
            $this->blogRepository
        );
    }

    public function testBlogReturnsViewWithBlogs(): void
    {
        $request = new Request('GET', '/blog', [], []);

        $blogs = [new Blog(), new Blog()];

        $expectedResponse = $this->createMock(Response::class);

        $this->blogRepository
            ->expects($this->once())
            ->method('all')
            ->willReturn($blogs);

        $this->responseFactory
            ->expects($this->once())
            ->method('view')
            ->willReturn($expectedResponse);

        $response = $this->controller->blog($request);

        $this->assertSame($expectedResponse, $response);
    }

    public function testCreateReturnsCreateView(): void
    {
        $request = new Request('GET', '/blog/create', [], []);

        $expectedResponse = $this->createMock(Response::class);

        $this->responseFactory
            ->expects($this->once())
            ->method('view')
            ->with(
                '/blog/create.html.twig',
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
            '/blog',
            [],
            [
                'title' => '',
                'description' => '',
                'image' => '',
                'category' => '',
                'publish_date' => ''
            ]
        );

        $expectedResponse = $this->createMock(Response::class);

        $this->responseFactory
            ->expects($this->once())
            ->method('view')
            ->with(
                'blog/create.html.twig',
                $this->callback(function ($data) {
                    return isset($data['errors']);
                })
            )
            ->willReturn($expectedResponse);

        $response = $this->controller->store($request);

        $this->assertSame($expectedResponse, $response);
    }

    public function testStoreCreatesBlogAndRedirects(): void
    {
        $request = new Request(
            'POST',
            '/blog',
            [],
            [
                'title' => 'My Blog',
                'description' => 'Blog Description',
                'image' => 'image.jpg',
                'category' => 'Tech',
                'publish_date' => '2026-06-01'
            ]
        );

        $blog = new Blog();
        $blog->id = 1;

        $expectedResponse = $this->createMock(Response::class);

        $this->blogRepository
            ->expects($this->once())
            ->method('insert')
            ->with(
                $this->callback(function ($blog) {
                    return $blog->title === 'My Blog'
                        && $blog->description === 'Blog Description'
                        && $blog->image === 'image.jpg'
                        && $blog->category === 'Tech'
                        && $blog->publish_date === '2026-06-01';
                })
            )
            ->willReturn($blog);

        $this->responseFactory
            ->expects($this->once())
            ->method('redirect')
            ->with('/blog')
            ->willReturn($expectedResponse);

        $response = $this->controller->store($request);

        $this->assertSame($expectedResponse, $response);
    }

    public function testShowReturnsNotFoundWhenBlogDoesNotExist(): void
    {
        $request = new Request(
            'GET',
            '/blog/99',
            [],
            ['id' => '99']
        );

        $expectedResponse = $this->createMock(Response::class);

        $this->blogRepository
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

    public function testShowReturnsViewWhenBlogExists(): void
    {
        $request = new Request(
            'GET',
            '/blog/1',
            [],
            ['id' => '1']
        );

        $blog = new Blog();
        $blog->id = 1;

        $expectedResponse = $this->createMock(Response::class);

        $this->blogRepository
            ->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($blog);

        $this->responseFactory
            ->expects($this->once())
            ->method('view')
            ->willReturn($expectedResponse);

        $response = $this->controller->show($request);

        $this->assertSame($expectedResponse, $response);
    }

    public function testUpdateReturnsNotFoundWhenBlogDoesNotExist(): void
    {
        $request = new Request(
            'POST',
            '/blog/update',
            [],
            ['id' => '99']
        );

        $expectedResponse = $this->createMock(Response::class);

        $this->blogRepository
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

    public function testDeleteReturnsNotFoundWhenBlogDoesNotExist(): void
    {
        $request = new Request(
            'POST',
            '/blog/delete',
            [],
            ['id' => '99']
        );

        $expectedResponse = $this->createMock(Response::class);

        $this->blogRepository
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

    public function testBlogPostReturnsViewWithBlogs(): void
    {
        $request = new Request(
            'GET',
            '/blogpost',
            [],
            []
        );

        $blogs = [new Blog(), new Blog()];

        $expectedResponse = $this->createMock(Response::class);

        $this->blogRepository
            ->expects($this->once())
            ->method('all')
            ->willReturn($blogs);

        $this->responseFactory
            ->expects($this->once())
            ->method('view')
            ->with(
                '/blog/blogpost.html.twig',
                $this->callback(function ($data) use ($blogs) {
                    return $data['blogs'] === $blogs;
                })
            )
            ->willReturn($expectedResponse);

        $response = $this->controller->blogpost($request);

        $this->assertSame($expectedResponse, $response);
    }

    public function testStoreReturnsValidationError(): void
    {
        $request = $this->createMock(Request::class);
        $request->method('get')->willReturn('');

        $request->session = $this->createMock(\Framework\Session::class);

        $this->responseFactory
            ->expects($this->once())
            ->method('view')
            ->willReturn($this->createMock(Response::class));

        $this->controller->store($request);
    }
}
