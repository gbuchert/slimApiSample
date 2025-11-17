<?php declare(strict_types=1);

namespace Infrastructure\User\Action;

use App\Application\Common\Actions\ActionPayload;
use App\Domain\PointsLog\PointsLog;
use App\Domain\PointsLog\PointsLogRepository;
use App\Domain\User\User;
use App\Domain\User\UserRepository;
use App\Infrastructure\Action\UserRedeemAction;
use Nyholm\Psr7\Response;
use Nyholm\Psr7\ServerRequest;
use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;
use function json_decode;
use function json_encode;
use const JSON_PRETTY_PRINT;
use const JSON_THROW_ON_ERROR;

class UserRedeemActionTest extends TestCase
{
    public function testUserRedeemActionHappyPath(): void
    {
        $userId        = 1;
        $initialPoints = 20;
        $redeemedPoints = 5;
        $reason        = 'Gift card redemption';

        $user = new User('Roland', 'Deschain', 'roland@example.com');
        $user->setId($userId);
        $user->setPointsBalance($initialPoints);

        $postData = [
            'points'            => $redeemedPoints,
            'reason_for_change' => $reason,
        ];

        $logger = $this->createMock(LoggerInterface::class);
        $logger
            ->expects($this->once())
            ->method('info')
            ->with($this->stringContains('User of id `1` has redeemed `5` points.'));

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
            ->with($this->callback(function (PointsLog $log) use ($redeemedPoints, $reason, $user) {
                return $log->getPointsChange() === -$redeemedPoints
                    && $log->getReasonForChange() === $reason
                    && $log->getUser() === $user;
            }));

        $action = new UserRedeemAction($logger, $userRepository, $pointsLogRepository);

        $request = (new ServerRequest('POST', '/users/' . $userId . '/redeem'))
            ->withParsedBody($postData);
        $response = new Response();

        $response = $action($request, $response, ['id' => (string) $userId]);

        $this->assertSame(
            $initialPoints - $redeemedPoints,
            $user->getPointsBalance(),
            'User points balance should be decreased by redeemed points'
        );

        $this->assertSame(200, $response->getStatusCode());

        $body    = (string) $response->getBody();
        $decoded = json_decode($body, true);

        $this->assertIsArray($decoded);
        $this->assertArrayHasKey('statusCode', $decoded);
        $this->assertArrayHasKey('data', $decoded);
        $this->assertSame(200, $decoded['statusCode']);
        $this->assertIsArray($decoded['data']);
        $this->assertCount(1, $decoded['data']);

        // Optional: strict comparison using ActionPayload([$user])
        $expectedPayload = new ActionPayload(200, [$user]);
        $expectedJson    = json_encode($expectedPayload, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT);
        $this->assertJsonStringEqualsJsonString($expectedJson, $body);
    }

    public function testUserRedeemActionValidationError(): void
    {
        $userId = 1;

        $postData = [
            'points' => -10,
        ];

        $user = new User('Roland', 'Deschain', 'roland@example.com');
        $user->setId($userId);
        $user->setPointsBalance(20);

        $logger = $this->createMock(LoggerInterface::class);
        $logger->expects($this->never())->method('info');

        $userRepository = $this->createMock(UserRepository::class);
        $userRepository->expects($this->any())->method('findUserOfId')->willReturn($user);
        $userRepository->expects($this->never())->method('update');

        $pointsLogRepository = $this->createMock(PointsLogRepository::class);
        $pointsLogRepository->expects($this->never())->method('add');

        $action = new UserRedeemAction($logger, $userRepository, $pointsLogRepository);

        $request = (new ServerRequest('POST', '/users/' . $userId . '/redeem'))
            ->withParsedBody($postData);
        $response = new Response();

        $response = $action($request, $response, ['id' => (string) $userId]);

        $this->assertSame(400, $response->getStatusCode());

        $body    = (string) $response->getBody();
        $decoded = json_decode($body, true);

        $this->assertIsArray($decoded);
        $this->assertArrayHasKey('statusCode', $decoded);
        $this->assertArrayHasKey('data', $decoded);
        $this->assertSame(400, $decoded['statusCode']);

        $this->assertArrayHasKey('points', $decoded['data']);
        $this->assertArrayHasKey('reason_for_change', $decoded['data']);
    }
}