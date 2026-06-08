<?php

namespace Unit\Controllers;

use App\Controllers\FaqController;
use App\Models\Faq;
use App\Repositories\FaqRepositoryInterface;
use Framework\Request;
use Framework\Response;
use Framework\ResponseFactory;
use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

#[AllowMockObjectsWithoutExpectations]
class FaqControllerTest extends TestCase
{
    private FaqRepositoryInterface&MockObject $faqRepository;
    private ResponseFactory&MockObject $responseFactory;

    private FaqController $controller;

    protected function setUp(): void
    {
        parent::setUp();

        $this->faqRepository = $this->createMock(FaqRepositoryInterface::class);
        $this->responseFactory = $this->createMock(ResponseFactory::class);

        $this->controller = new FaqController(
            $this->responseFactory,
            $this->faqRepository
        );
    }

    public function testFaqReturnsViewWithAllFaqs(): void
    {
        $request = new Request('GET', '/faq', [], []);

        $faqs = [new Faq(), new Faq()];

        $expectedResponse = $this->createMock(Response::class);

        $this->faqRepository
            ->expects($this->once())
            ->method('all')
            ->willReturn($faqs);

        $this->responseFactory
            ->expects($this->once())
            ->method('view')
            ->with(
                '/faq/faq.html.twig',
                $this->callback(function ($data) use ($faqs) {
                    return $data['faq'] === $faqs;
                })
            )
            ->willReturn($expectedResponse);

        $response = $this->controller->faq($request);

        $this->assertSame($expectedResponse, $response);
    }

    public function testCreateReturnsCreateView(): void
    {
        $request = new Request('GET', '/faq/create', [], []);

        $expectedResponse = $this->createMock(Response::class);

        $this->responseFactory
            ->expects($this->once())
            ->method('view')
            ->with(
                '/faq/create.html.twig',
                $this->isArray()
            )
            ->willReturn($expectedResponse);

        $response = $this->controller->create($request);

        $this->assertSame($expectedResponse, $response);
    }

    public function testStoreReturnsErrorsWhenQuestionMissing(): void
    {
        $request = new Request(
            'POST',
            '/faq',
            [],
            [
                'question' => '',
                'answer' => 'Test Answer'
            ]
        );

        $expectedResponse = $this->createMock(Response::class);

        $this->responseFactory
            ->expects($this->once())
            ->method('view')
            ->with(
                'faq/create.html.twig',
                $this->callback(function ($data) {
                    return isset($data['errors']['question']);
                })
            )
            ->willReturn($expectedResponse);

        $response = $this->controller->store($request);

        $this->assertSame($expectedResponse, $response);
    }

    public function testStoreCreatesFaqAndRedirects(): void
    {
        $request = new Request(
            'POST',
            '/faq',
            [],
            [
                'question' => 'Test Question',
                'answer' => 'Test Answer'
            ]
        );

        $faq = new Faq();
        $faq->id = 1;
        $faq->question = 'Test Question';
        $faq->answer = 'Test Answer';

        $expectedResponse = $this->createMock(Response::class);

        $this->faqRepository
            ->expects($this->once())
            ->method('insert')
            ->with(
                $this->callback(function ($faq) {
                    return $faq->question === 'Test Question'
                        && $faq->answer === 'Test Answer';
                })
            )
            ->willReturn($faq);

        $this->responseFactory
            ->expects($this->once())
            ->method('redirect')
            ->with('/faq')
            ->willReturn($expectedResponse);

        $response = $this->controller->store($request);

        $this->assertSame($expectedResponse, $response);
    }

    public function testShowReturnsNotFoundWhenFaqDoesNotExist(): void
    {
        $request = new Request(
            'GET',
            '/faq/99',
            [],
            ['id' => '99']
        );

        $expectedResponse = $this->createMock(Response::class);

        $this->faqRepository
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

    public function testShowReturnsFaqView(): void
    {
        $request = new Request(
            'GET',
            '/faq/1',
            [],
            ['id' => '1']
        );

        $faq = new Faq();
        $faq->id = 1;
        $faq->question = 'Question';
        $faq->answer = 'Answer';

        $expectedResponse = $this->createMock(Response::class);

        $this->faqRepository
            ->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($faq);

        $this->responseFactory
            ->expects($this->once())
            ->method('view')
            ->willReturn($expectedResponse);

        $response = $this->controller->show($request);

        $this->assertSame($expectedResponse, $response);
    }

    public function testUpdateReturnsNotFoundWhenFaqDoesNotExist(): void
    {
        $request = new Request(
            'POST',
            '/faq/update',
            [],
            ['id' => '99']
        );

        $expectedResponse = $this->createMock(Response::class);

        $this->faqRepository
            ->method('find')
            ->willReturn(null);

        $this->responseFactory
            ->expects($this->once())
            ->method('notFound')
            ->willReturn($expectedResponse);

        $response = $this->controller->update($request);

        $this->assertSame($expectedResponse, $response);
    }

    public function testDeleteReturnsNotFoundWhenFaqDoesNotExist(): void
    {
        $request = new Request(
            'POST',
            '/faq/delete',
            [],
            ['id' => '99']
        );

        $expectedResponse = $this->createMock(Response::class);

        $this->faqRepository
            ->method('find')
            ->willReturn(null);

        $this->responseFactory
            ->expects($this->once())
            ->method('notFound')
            ->willReturn($expectedResponse);

        $response = $this->controller->delete($request);

        $this->assertSame($expectedResponse, $response);
    }
}
