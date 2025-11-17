<?php declare(strict_types=1);

use App\Domain\PointsLog\PointsLogRepository;
use App\Domain\User\UserRepository;
use App\Infrastructure\Persistence\DatabaseUserRepository;
use function DI\autowire;
use App\Infrastructure\Persistence\DatabasePointsLogRepository;

return [
    UserRepository::class => autowire(DatabaseUserRepository::class),
    PointsLogRepository::class => autowire(DatabasePointsLogRepository::class),
];
