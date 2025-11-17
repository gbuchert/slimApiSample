<?php declare(strict_types=1);

namespace Infrastructure\User\Action;

use App\Application\Common\Actions\ActionPayload;
use App\Domain\PointsLog\PointsLog;
use App\Domain\PointsLog\PointsLogRepository;
use App\Domain\User\User;
use App\Domain\User\UserRepository;
use App\Infrastructure\Action\UserEarnAction;
use Nyholm\Psr7\Response;
use Nyholm\Psr7\ServerRequest;
use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;
use function json_decode;
use function json_encode;
use const JSON_PRETTY_PRINT;
use const JSON_THROW_ON_ERROR;

class UserEarnActionTest extends TestCase
{
    public function testUserEarnActionHappyPath(): void
    {
        $userId = 1;
        $initialPoints = 10;
        $earnedPoints = 5;
        $reason = 'Referral bonus';

        // User starting with some points
        $user = new User('Roland', 'Deschain', 'roland@example.com');
        $user->setId($userId);
        $user->setPointsBalance($initialPoints);

        $postData = [
            'points'            => $earnedPoints,
            'reason_for_change' => $reason,
        ];

        $logger = $this->createMock(LoggerInterface::class);
        $logger
            ->expects($this->once())
            ->method('info')
            ->with($this->stringContains('User of id `1` has earned `5` points.'));

        $userRepository = $this->createMock(UserRepository::class);
        $userRepository
            ->expects($this->once())
            ->method('findUserOfId')
            ->with($userId)
            ->willReturn($user);

        $userRepository
            ->expects($this->once())
            ->method('update')
            ->with($this->identicalTo($user));

        $pointsLogRepository = $this->createMock(PointsLogRepository::class);
        $pointsLogRepository
            ->expects($this->once())
            ->method('add')
            ->with($this->callback(function (PointsLog $log) use ($earnedPoints, $reason, $user) {
                return $log->getPointsChange() === $earnedPoints
                    && $log->getReasonForChange() === $reason
                    && $log->getUser() === $user;
            }));

        $action = new UserEarnAction($logger, $userRepository, $pointsLogRepository);

        $request = (new ServerRequest('POST', '/users/' . $userId . '/earn'))
            ->withParsedBody($postData);
        $response = new Response();

        $response = $action($request, $response, ['id' => (string) $userId]);

        $this->assertSame(
            $initialPoints + $earnedPoints,
            $user->getPointsBalance(),
            'User points balance should be increased by earned points'
        );

        $this->assertSame(200, $response->getStatusCode());

        $body = (string) $response->getBody();
        $decoded = json_decode($body, true);

        $this->assertIsArray($decoded);
        $this->assertArrayHasKey('statusCode', $decoded);
        $this->assertArrayHasKey('data', $decoded);
        $this->assertSame(200, $decoded['statusCode']);
        $this->assertIsArray($decoded['data']);
        $this->assertCount(1, $decoded['data']);

        $expectedPayload = new ActionPayload(200, [$user]);
        $expectedJson    = json_encode($expectedPayload, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT);
        $this->assertJsonStringEqualsJsonString($expectedJson, $body);
    }

    public function testUserEarnActionValidationError(): void
    {
        $userId = 1;

        $postData = [
            'points' => -5,
        ];

        $logger = $this->createMock(LoggerInterface::class);
        $logger->expects($this->never())->method('info');

        $userRepository = $this->createMock(UserRepository::class);
        $userRepository->expects($this->never())->method('findUserOfId');
        $userRepository->expects($this->never())->method('update');

        $pointsLogRepository = $this->createMock(PointsLogRepository::class);
        $pointsLogRepository->expects($this->never())->method('add');

        $action = new UserEarnAction($logger, $userRepository, $pointsLogRepository);

        $request = (new ServerRequest('POST', '/users/' . $userId . '/earn'))
            ->withParsedBody($postData);
        $response = new Response();

        $response = $action($request, $response, ['id' => (string) $userId]);

        $this->assertSame(400, $response->getStatusCode());

        $body = (string) $response->getBody();
        $decoded = json_decode($body, true);

        $this->assertIsArray($decoded);
        $this->assertArrayHasKey('statusCode', $decoded);
        $this->assertArrayHasKey('data', $decoded);
        $this->assertSame(400, $decoded['statusCode']);

        $this->assertArrayHasKey('points', $decoded['data']);
        $this->assertArrayHasKey('reason_for_change', $decoded['data']);
    }
}