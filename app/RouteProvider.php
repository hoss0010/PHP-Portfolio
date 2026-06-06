<?php

namespace App;

use App\Controllers\ApiController;
use App\Controllers\BlogController;
use App\Controllers\BlogpostController;
use App\Controllers\DashboardController;
use App\Controllers\FaqController;
use App\Controllers\HomeController;
use App\Controllers\ProfileController;
use App\Controllers\UserController;
use App\Middleware\AuthMiddleware;
use Exception;
use Framework\RouteProviderInterface;
use Framework\Router;
use Framework\ServiceContainer;

class RouteProvider implements RouteProviderInterface
{
    /**
     * @throws Exception
     */
    public function register(Router $router, ServiceContainer $container): void
    {
        $authMiddleware = $container->get(AuthMiddleware::class);
        $router->addMiddleware([$authMiddleware, "handle"]);

        $homeController = $container->get(HomeController::class);
        $router->addRoute("GET", "/", [$homeController, "profile"]);
        $router->addRoute("GET", "/about", [$homeController, "about"]);

        $userController = $container->get(UserController::class);
        $router->addRoute("GET", "/login", [$userController, "loginForm"]);
        $router->addRoute("POST", "/login", [$userController, "login"]);
        $router->addRoute("GET", "/logout", [$userController, "logout"]);
        $router->addRoute("POST", "/guest", [$userController, "loginAsGuest"]);
        $router->addRoute("GET", "/register", [$userController, "registerForm"]);
        $router->addRoute("POST", "/register", [$userController, "register"]);

        $dashboardController = $container->get(DashboardController::class);
        $router->addRoute("GET", "/dashboard", [$dashboardController, "dashboard"]);
        $router->addRoute("GET", "/dashboard/create", [$dashboardController, "create"])
            ->addMiddleware([$authMiddleware, "requireAdmin"]);
        $router->addRoute("POST", "/dashboard", [$dashboardController, "store"])
            ->addMiddleware([$authMiddleware, "requireAdmin"]);
        $router->addRoute("GET", "/dashboard/(?<id>\d+)/edit", [$dashboardController, "show"]);
        $router->addRoute("POST", "/dashboard/(?<id>\d+)/edit", [$dashboardController, "update"])
            ->addMiddleware([$authMiddleware, "requireAdmin"]);
        $router->addRoute("GET", "/dashboard/(?<id>\d+)/delete", [$dashboardController, "delete"])
            ->addMiddleware([$authMiddleware, "requireAdmin"]);

        $blogController = $container->get(BlogController::class);
        $router->addRoute("GET", "/blog", [$blogController, "blog"]);
        $router->addRoute("GET", "/blog/create", [$blogController, "create"])
            ->addMiddleware([$authMiddleware, "requireAdmin"]);
        $router->addRoute("POST", "/blog", [$blogController, "store"]);
        $router->addRoute("GET", "/blog/(?<id>\d+)/edit", [$blogController, "show"])
            ->addMiddleware([$authMiddleware, "requireAdmin"]);
        $router->addRoute("POST", "/blog/(?<id>\d+)/edit", [$blogController, "update"])
            ->addMiddleware([$authMiddleware, "requireAdmin"]);
        $router->addRoute("GET", "/blog/(?<id>\d+)/delete", [$blogController, "delete"])
            ->addMiddleware([$authMiddleware, "requireAdmin"]);
        // blogpost page
        $router->addRoute("GET", "/blog/blogpost", [$blogController, "blogpost"]);


        $faqController = $container->get(FaqController::class);
        $router->addRoute("GET", "/faq", [$faqController, "faq"]);
        $router->addRoute("GET", "/faq/create", [$faqController, "create"])
            ->addMiddleware([$authMiddleware, "requireAdmin"]);
        $router->addRoute("POST", "/faq", [$faqController, "store"])
            ->addMiddleware([$authMiddleware, "requireAdmin"]);
        $router->addRoute("GET", "/faq/(?<id>\d+)/edit", [$faqController, "show"])
            ->addMiddleware([$authMiddleware, "requireAdmin"]);
        $router->addRoute("POST", "/faq/(?<id>\d+)/edit", [$faqController, "update"])
            ->addMiddleware([$authMiddleware, "requireAdmin"]);
        $router->addRoute("GET", "/faq/(?<id>\d+)/delete", [$faqController, "delete"])
            ->addMiddleware([$authMiddleware, "requireAdmin"]);

        $apiController = $container->get(ApiController::class);
        $router->addRoute('GET', '/api/dashboard', [$apiController, 'dashboard']);
        $router->addRoute('GET', '/dashboard/api-view', [$dashboardController, 'apiView']);

        $router->addRoute('GET', '/api/faqs', [$apiController, 'faqs']);
        $router->addRoute('GET', '/faq/api-view', [$faqController, 'apiView']);
    }
}
