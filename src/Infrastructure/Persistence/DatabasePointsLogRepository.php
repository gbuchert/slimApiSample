<?php declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use App\Domain\PointsLog\PointsLog;
use App\Domain\PointsLog\PointsLogNotFoundException;
use App\Domain\PointsLog\PointsLogRepository;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\EntityRepository;

class DatabasePointsLogRepository implements PointsLogRepository
{
    private readonly EntityRepository $repository;

    public function __construct(
        private readonly EntityManager $entity_manager,
    ) {
        $this->repository = $entity_manager->getRepository(PointsLog::class);
    }

    /**
     * {@inheritdoc}
     */
    public function findPointsLogOfId($id): PointsLog
    {
        $points_log = $this->repository->find($id);

        if ($points_log === null) {
            throw new PointsLogNotFoundException();
        }

        return $points_log;
    }

    public function findPointsLogOfUserId(int $userId): array
    {
        $points_logs = $this->entity_manager->getRepository(PointsLog::class)->findBy(['userId' => $userId]);

        return $points_logs;
    }

    public function add(PointsLog $pointsLog): void
    {
        $this->entity_manager->persist($pointsLog);
        $this->entity_manager->flush();
    }
}
