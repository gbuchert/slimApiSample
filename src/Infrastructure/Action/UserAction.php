<?php declare(strict_types=1);

namespace App\Infrastructure\Action;

use App\Application\Common\Actions\Action;
use App\Domain\PointsLog\PointsLogRepository;
use App\Domain\User\UserRepository;
use Psr\Log\LoggerInterface;

abstract class UserAction extends Action
{
    public function __construct(
        LoggerInterface $logger,
        protected UserRepository $user_repository,
        protected PointsLogRepository $points_log_repository,
    ) {
        parent::__construct($logger);
    }
}
