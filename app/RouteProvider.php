<?php

namespace App;

use App\Controllers\BlogController;
use App\Controllers\BlogpostController;
use App\Controllers\DashboardController;
use App\Controllers\FaqController;
use App\Controllers\HomeController;
use App\Controllers\ProfileController;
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

        $homeController = $container->get(HomeController::class);
        $router->addRoute("GET", "/", [$homeController, "index"]);

        $profileController = $container->get(ProfileController::class);
        $router->addRoute("GET", "/profile", [$profileController, "profile"]);

        $dashboardController = $container->get(DashboardController::class);
        $router->addRoute("GET", "/dashboard", [$dashboardController, "dashboard"]);
        $router->addRoute("GET", "/dashboard/create", [$dashboardController, "create"]);
        $router->addRoute("POST", "/dashboard", [$dashboardController, "store"]);
        $router->addRoute("GET", "/dashboard/(?<id>\d+)/edit", [$dashboardController, "show"]);
        $router->addRoute("POST", "/dashboard/(?<id>\d+)/edit", [$dashboardController, "update"]);
        $router->addRoute("GET", "/dashboard/(?<id>\d+)/delete", [$dashboardController, "delete"]);

        $blogController = $container->get(BlogController::class);
        $router->addRoute("GET", "/blog", [$blogController, "blog"]);
        $router->addRoute("GET", "/blog/create", [$blogController, "create"]);
        $router->addRoute("GET", "/blog/blogpost", [$blogController, "blogpost"]);
        $router->addRoute("POST", "/blog", [$blogController, "store"]);
        $router->addRoute("GET", "/blog/(?<id>\d+)/edit", [$blogController, "show"]);
        $router->addRoute("POST", "/blog/(?<id>\d+)/edit", [$blogController, "update"]);
        $router->addRoute("GET", "/blog/(?<id>\d+)/delete", [$blogController, "delete"]);


        $faqController = $container->get(FaqController::class);
        $router->addRoute("GET", "/faq", [$faqController, "faq"]);
        $router->addRoute("GET", "/faq/create", [$faqController, "create"]);
        $router->addRoute("POST", "/faq", [$faqController, "store"]);
        $router->addRoute("GET", "/faq/(?<id>\d+)/edit", [$faqController, "show"]);
        $router->addRoute("POST", "/faq/(?<id>\d+)/edit", [$faqController, "update"]);
        $router->addRoute("GET", "/faq/(?<id>\d+)/delete", [$faqController, "delete"]);

        $blogpostController = $container->get(BlogPostController::class);
        $router->addRoute("GET", "/blogpost", [$blogpostController, "blogpost"]);
    }
}
