<?php declare(strict_types=1);

namespace Infrastructure\User\Action;

use App\Domain\PointsLog\PointsLogRepository;
use App\Domain\User\User;
use App\Domain\User\UserRepository;
use App\Infrastructure\Action\AddUserAction;
use Nyholm\Psr7\Response;
use Nyholm\Psr7\ServerRequest;
use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;
use function json_decode;

class AddUserActionTest extends TestCase
{
    public function testActionWithValidData(): void
    {
        $post = [
            'first_name' => 'Roland',
            'last_name'  => 'Deschain',
            'email'      => 'rdeschain@tet.com',
        ];

        $logger = $this->createMock(LoggerInterface::class);
        $logger
            ->expects($this->once())
            ->method('info')
            ->with($this->stringContains('User with email `rdeschain@tet.com` was added.'));

        $userRepository = $this->createMock(UserRepository::class);
        $userRepository
            ->expects($this->once())
            ->method('add')
            ->with($this->isInstanceOf(User::class));

        $pointsLogRepository = $this->createMock(PointsLogRepository::class);

        $action = new AddUserAction($logger, $userRepository, $pointsLogRepository);

        $request = (new ServerRequest('POST', '/users'))
            ->withParsedBody($post);
        $response = new Response();

        $response = $action($request, $response, []);

        $this->assertSame(201, $response->getStatusCode());

        $body = (string) $response->getBody();
        $decoded = json_decode($body, true);

        $this->assertIsArray($decoded);
        $this->assertArrayHasKey('statusCode', $decoded);
        $this->assertArrayHasKey('data', $decoded);

        $this->assertSame(201, $decoded['statusCode']);
        $this->assertSame('Roland', $decoded['data']['first_name']);
        $this->assertSame('Deschain', $decoded['data']['last_name']);
        $this->assertSame('rdeschain@tet.com', $decoded['data']['email']);
    }

    public function testActionWithInvalidDataReturns400AndErrors(): void
    {
        $post = [];

        $logger = $this->createMock(LoggerInterface::class);
        $logger->expects($this->never())->method('info');

        $userRepository = $this->createMock(UserRepository::class);
        $userRepository->expects($this->never())->method('add');

        $pointsLogRepository = $this->createMock(PointsLogRepository::class);

        $action = new AddUserAction($logger, $userRepository, $pointsLogRepository);

        $request = (new ServerRequest('POST', '/users'))
            ->withParsedBody($post);
        $response = new Response();

        $response = $action($request, $response, []);

        $this->assertSame(400, $response->getStatusCode());

        $body = (string) $response->getBody();
        $decoded = json_decode($body, true);

        $this->assertIsArray($decoded);
        $this->assertArrayHasKey('statusCode', $decoded);
        $this->assertArrayHasKey('data', $decoded);

        $this->assertSame(400, $decoded['statusCode']);
        $this->assertArrayHasKey('first_name', $decoded['data']);
        $this->assertArrayHasKey('last_name', $decoded['data']);
        $this->assertArrayHasKey('email', $decoded['data']);
    }
}