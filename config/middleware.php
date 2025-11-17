<?php declare(strict_types=1);

use App\Infrastructure\Common\Middleware\ExceptionCatcherMiddleware;
use Kekos\ParseRequestBodyMiddleware\ParseRequestBodyMiddleware;
use Slim\App;
use App\Infrastructure\Common\Middleware\RequireAPIKey;

return static function (App $app) {
    $container = $app->getContainer();
    if ($container === null) {
        throw new RuntimeException('Container not configured');
    }

    $app->addMiddleware($container->get(ParseRequestBodyMiddleware::class));
    $app->addMiddleware($container->get(ExceptionCatcherMiddleware::class));
    $app->addMiddleware($container->get(RequireAPIKey::class));
};
