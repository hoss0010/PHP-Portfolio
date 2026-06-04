<?php

namespace Framework;

use JsonException;
use Twig\Environment;
use Twig\Extension\DebugExtension;
use Twig\Loader\FilesystemLoader;

class ResponseFactory
{
    private Environment $twig;
    /**
     * @var array<string|int, mixed>
     */
    public array $globalContext = [];

    public function __construct(bool $debugMode, string $viewsPath)
    {
        $loader = new FilesystemLoader($viewsPath);
        $this->twig = new Environment($loader, ['debug' => $debugMode]);
        if ($debugMode) {
            $this->twig->addExtension(new DebugExtension());
        }
    }

    /**
     * @param string $view
     * @param array<mixed> $context
     * @return Response
     */
    public function view(string $view, array $context = []): Response
    {
        try {
            $content = $this->twig->render($view, array_merge($this->globalContext, $context));
            return new Response($content, 200);
        } catch (\Exception $e) {
            return new Response($e->getMessage(), 500);
        }
    }
    public function notFound(): Response
    {
        try {
            $content = $this->twig->render('404.html.twig');
            return new Response($content, 404);
        } catch (\Exception $e) {
            return new Response($e->getMessage(), 500);
        }
    }
    public function internalError(): Response
    {
        try {
            $content = $this->twig->render('500.html.twig');
            return new Response($content, 500);
        } catch (\Exception $e) {
            return new Response($e->getMessage(), 500);
        }
    }
    public function redirect(string $url): Response
    {
        return new Response("", 302, "Location:" . $url);
    }
    public function notAuthorized(): Response
    {
        try {
            $content = $this->twig->render('401.html.twig');
            return new Response($content, 401);
        } catch (\Exception $e) {
            return new Response($e->getMessage(), 401);
        }
    }

    /**
     * @throws JsonException
     */
    public function json(mixed $data, int $statusCode = 200): Response
    {
        return new Response(
            json_encode($data, JSON_THROW_ON_ERROR),
            $statusCode,
            'Content-Type: application/json'
        );
    }
}
