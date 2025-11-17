<?php

declare(strict_types=1);

namespace App\Infrastructure\Common\Middleware;

use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface as RequestHandler;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ResponseFactoryInterface as ResponseFactory;

class RequireAPIKey implements MiddlewareInterface
{
    public function __construct(private ResponseFactory $responseFactory)
    {
    }
    public function process(Request $request, RequestHandler $handler): Response
    {
        if (!$request->hasHeader('X-API-Key') || $request->getHeaderLine('X-API-Key') !== $_SERVER['API_KEY']) {
            $response = $this->responseFactory->createResponse();

            $response->getBody()
                    ->write(json_encode('API Key missing from request'));

            return $response->withStatus(403);
        }

        $response = $handler->handle($request);

        return $response;
    }
}