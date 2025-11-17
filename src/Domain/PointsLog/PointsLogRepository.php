<?php declare(strict_types=1);

namespace App\Domain\PointsLog;

interface PointsLogRepository
{
    /**
     * @throws PointsLogNotFoundException
     */
    public function findPointsLogOfId($id): PointsLog;

    public function findPointsLogOfUserId(int $userId): array;

    public function add(PointsLog $pointsLog): void;
}
