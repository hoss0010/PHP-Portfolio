<?php

namespace Framework;

use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Error\SyntaxError;

class Router
{
    /** @var Route[] */
    public array $routes;
    public ResponseFactory $responseFactory;
    public function __construct(ResponseFactory $responseFactory)
    {
        $this->responseFactory = $responseFactory;
    }

    /**
     * @throws SyntaxError
     * @throws RuntimeError
     * @throws LoaderError
     */
    public function dispatch(Request $request): Response
    {
        $matchedRoute = null;

        foreach ($this->routes as $route) {
            if ($route->matches($request->method, $request->path)) {
                $matchedRoute = $route;
                break;
            }
        }

        if ($matchedRoute === null) {
            //Page not found, return 404
            return $this->responseFactory->notFound();
        }

        $callback = $matchedRoute->callback;
        $response = $callback();
        return $response;
    }
    public function addRoute(string $method, string $path, callable $callback): void
    {
        $this->routes[] = new Route($method, $path, $callback);
    }
}
