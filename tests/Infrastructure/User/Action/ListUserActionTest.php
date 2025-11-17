<?php declare(strict_types=1);

namespace Infrastructure\User\Action;

use App\Application\Common\Actions\ActionPayload;
use App\Domain\PointsLog\PointsLogRepository;
use App\Domain\User\User;
use App\Domain\User\UserRepository;
use App\Infrastructure\Action\ListUsersAction;
use Nyholm\Psr7\Response;
use Nyholm\Psr7\ServerRequest;
use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;
use function json_decode;
use function json_encode;
use const JSON_PRETTY_PRINT;
use const JSON_THROW_ON_ERROR;

class ListUserActionTest extends TestCase
{
    public function testActionReturnsUsersAndLogsView(): void
    {
        $user1 = new User('Roland', 'Deschain', 'roland@example.com');
        $user2 = new User('Susan', 'Delgado', 'susan@example.com');
        $users = [$user1, $user2];

        $logger = $this->createMock(LoggerInterface::class);
        $logger
            ->expects($this->once())
            ->method('info')
            ->with('Users list was viewed.');

        $userRepository = $this->createMock(UserRepository::class);
        $userRepository
            ->expects($this->once())
            ->method('findAll')
            ->willReturn($users);

        $pointsLogRepository = $this->createMock(PointsLogRepository::class);

        $action = new ListUsersAction($logger, $userRepository, $pointsLogRepository);

        $request = new ServerRequest('GET', '/users');
        $response = new Response();

        $response = $action($request, $response, []);

        $this->assertSame(200, $response->getStatusCode());

        $body = (string) $response->getBody();
        $decoded = json_decode($body, true);

        $this->assertIsArray($decoded);
        $this->assertArrayHasKey('statusCode', $decoded);
        $this->assertArrayHasKey('data', $decoded);
        $this->assertSame(200, $decoded['statusCode']);
        $this->assertCount(2, $decoded['data']);

        $this->assertSame('Roland', $decoded['data'][0]['first_name']);
        $this->assertSame('Deschain', $decoded['data'][0]['last_name']);
        $this->assertSame('roland@example.com', $decoded['data'][0]['email']);

        $this->assertSame('Susan', $decoded['data'][1]['first_name']);
        $this->assertSame('Delgado', $decoded['data'][1]['last_name']);
        $this->assertSame('susan@example.com', $decoded['data'][1]['email']);

        $expectedPayload = new ActionPayload(200, $users);
        $expectedJson = json_encode($expectedPayload, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT);
        $this->assertJsonStringEqualsJsonString($expectedJson, $body);
    }
}