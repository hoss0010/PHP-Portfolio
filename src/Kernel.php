<?php

namespace Framework;

use Exception;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Error\SyntaxError;

class Kernel
{
    private Router $router;
    private ServiceContainer $container;
    private ConfigManager $configManager;

    /** @param string[] $config
     * @throws Exception
     */
    public function __construct(array $config)
    {
        $this->container = new ServiceContainer();
        $this->configManager = new ConfigManager($config);
        $debugMode = $this->configManager->get('APP_ENV') != 'production';
        $viewsPath = $this->configManager->get('VIEWS_PATH');
        $responseFactory = new ResponseFactory($debugMode, $viewsPath);
        $this->container->set(ResponseFactory::class, $responseFactory);
        $dbName = $this->configManager->get('APP_DB');
        $database = new Database(__DIR__ . '/../' . $dbName);
        $this->container->set(Database::class, $database);
        $this->router = new Router($responseFactory);
    }
    public function registerRoutes(RouteProviderInterface $routeProvider): void
    {
        $routeProvider->register($this->router, $this->container);
    }

    public function registerServices(ServiceProviderInterface $serviceProvider): void
    {
        $serviceProvider->register($this->container);
    }

    /**
     * @throws SyntaxError
     * @throws RuntimeError
     * @throws LoaderError
     */
    public function handle(Request $request): Response
    {
        return $this->router->dispatch($request);
    }

    /**
     * @throws Exception
     */
    public function getDatabase(): Database
    {
        return $this->container->get(Database::class);
    }
}
