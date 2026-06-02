<?php

namespace App;

use App\Controllers\BlogController;
use App\Controllers\BlogpostController;
use App\Controllers\DashboardController;
use App\Controllers\FaqController;
use App\Controllers\HomeController;
use App\Controllers\ProfileController;
use App\Middleware\AuthMiddleware;
use App\Repositories\BlogRepository;
use App\Repositories\BlogRepositoryInterface;
use App\Repositories\DashboardRepository;
use App\Repositories\DashboardRepositoryInterface;
use App\Repositories\FaqRepository;
use App\Repositories\FaqRepositoryInterface;
use App\Repositories\UserRepository;
use App\Repositories\UserRepositoryInterface;
use App\Services\AuthService;
use Exception;
use Framework\Database;
use Framework\ResponseFactory;
use Framework\ServiceContainer;
use Framework\ServiceProviderInterface;

class ServiceProvider implements ServiceProviderInterface
{
    /**
     * @throws Exception
     */
    public function register(ServiceContainer $container): void
    {

        $responseFactory = $container->get(ResponseFactory::class);
        $database = $container->get(Database::class);

        $userRepository = new UserRepository($database);
        $container->set(UserRepositoryInterface::class, $userRepository);

        $dashboardRepository = new DashboardRepository($database);
        $container->set(DashboardRepositoryInterface::class, $dashboardRepository);

        $faqRepository = new FaqRepository($database);
        $container->set(FaqRepositoryInterface::class, $faqRepository);

        $blogRepository = new BlogRepository($database);
        $container->set(BlogRepositoryInterface::class, $blogRepository);

        $homeController = new HomeController($responseFactory);
        $container->set(HomeController::class, $homeController);

        $profileController = new ProfileController($responseFactory);
        $container->set(ProfileController::class, $profileController);

        $dashboardController = new DashboardController($responseFactory, $dashboardRepository);
        $container->set(DashboardController::class, $dashboardController);

        $blogController = new BlogController($responseFactory, $blogRepository);
        $container->set(BlogController::class, $blogController);

        $faqController = new FaqController($responseFactory, $faqRepository);
        $container->set(FaqController::class, $faqController);

        $authService = new AuthService($userRepository);

        $authMiddleware = new AuthMiddleware($authService, $responseFactory);
        $container->set(AuthMiddleware::class, $authMiddleware);
    }
}
