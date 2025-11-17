<?php declare(strict_types=1);

use App\Infrastructure\Common\Middleware\RequireAPIKey;
use App\Infrastructure\Action\AddUserAction;
use App\Infrastructure\Action\DeleteUserAction;
use App\Infrastructure\Action\ListUsersAction;
use App\Infrastructure\Action\UserEarnAction;
use App\Infrastructure\Action\UserRedeemAction;
use App\Infrastructure\Action\ViewUserAction;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\App;
use Slim\Interfaces\RouteCollectorProxyInterface as Group;

return static function (App $app) {
    $app->get('/', function (Request $request, Response $response) {
        $response->getBody()->write('Hello world!');
        return $response;
    });

    $app->group('/users', function (Group $group) {
        $group->get('', ListUsersAction::class);
        $group->post('', AddUserAction::class);
        $group->get('/{id}', ViewUserAction::class);
        $group->delete('/{id}', DeleteUserAction::class);
        $group->post('/{id}/earn', UserEarnAction::class);
        $group->post('/{id}/redeem', UserRedeemAction::class);
    })->add(RequireApiKey::class);
};
