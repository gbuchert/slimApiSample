<?php declare(strict_types=1);

namespace Infrastructure\User\Action;

use App\Application\Common\Actions\ActionPayload;
use App\Domain\PointsLog\PointsLogRepository;
use App\Domain\User\User;
use App\Domain\User\UserRepository;
use App\Infrastructure\Action\ViewUserAction;
use Nyholm\Psr7\Response;
use Nyholm\Psr7\ServerRequest;
use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;
use function json_decode;
use function json_encode;
use const JSON_PRETTY_PRINT;
use const JSON_THROW_ON_ERROR;

class ViewUserActionTest extends TestCase
{
    public function testActionReturnsUserAndLogsView(): void
    {
        $userId = 1;

        $user = new User(
            'Roland',
            'Deschain',
            'rdeschain@tet.com'
        );
        $user->setId($userId);

        $logger = $this->createMock(LoggerInterface::class);
        $logger
            ->expects($this->once())
            ->method('info')
            ->with($this->stringContains('User of id `1` was viewed.'));

        $userRepository = $this->createMock(UserRepository::class);
        $userRepository
            ->expects($this->once())
            ->method('findUserOfId')
            ->with($userId)
            ->willReturn($user);

        $pointsLogRepository = $this->createMock(PointsLogRepository::class);

        $action = new ViewUserAction($logger, $userRepository, $pointsLogRepository);

        $request = new ServerRequest('GET', '/users/' . $userId);
        $response = new Response();

        $response = $action($request, $response, ['id' => (string) $userId]);

        $this->assertSame(200, $response->getStatusCode());

        $body = (string) $response->getBody();
        $decoded = json_decode($body, true);

        $this->assertIsArray($decoded);
        $this->assertArrayHasKey('statusCode', $decoded);
        $this->assertArrayHasKey('data', $decoded);
        $this->assertSame(200, $decoded['statusCode']);

        $this->assertSame('Roland', $decoded['data']['first_name']);
        $this->assertSame('Deschain', $decoded['data']['last_name']);
        $this->assertSame('rdeschain@tet.com', $decoded['data']['email']);

        $expectedPayload = new ActionPayload(200, $user);
        $expectedJson = json_encode($expectedPayload, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT);
        $this->assertJsonStringEqualsJsonString($expectedJson, $body);
    }
}