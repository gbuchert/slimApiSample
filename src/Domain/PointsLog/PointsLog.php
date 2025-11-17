<?php

namespace App\Domain\PointsLog;

use DateTime;
use Doctrine\ORM\Mapping\Column;
use Doctrine\ORM\Mapping\Entity;
use Doctrine\ORM\Mapping\GeneratedValue;
use Doctrine\ORM\Mapping\Id;
use Doctrine\ORM\Mapping\Table;
use Doctrine\ORM\Mapping\ManyToOne;
use App\Domain\User\User;

#[Entity, Table(name: 'points_log')]
final class PointsLog {
    #[Id, Column(type: 'integer'), GeneratedValue(strategy: 'AUTO')]
    public int $id;

    #[ManyToOne(targetEntity: User::class, cascade: ["all"], fetch: 'LAZY', inversedBy: 'points_log')]
    public User $user;

    #[Column(type: 'integer')]
    public int $points_change;

    #[Column(type: 'string', length: 255)]
    public string $reason_for_change;

    #[Column(type: 'datetime')]
    public DateTime $created_at;

    public function __construct(
        int $points_change,
        string $reason_for_change,
        User $user
    ) {
        $this->points_change = $points_change;
        $this->reason_for_change = $reason_for_change;
        $this->user = $user;
        $this->created_at = new DateTime();
    }

    public function getUser(): User
    {
        return $this->user;
    }

    public function setUser(User $user): void
    {
        $this->user = $user;
    }

    public function getPointsChange(): int
    {
        return $this->points_change;
    }

    public function setPointsChange(int $points_change): void
    {
        $this->points_change = $points_change;
    }

    public function getReasonForChange(): string
    {
        return $this->reason_for_change;
    }

    public function setReasonForChange(string $reason_for_change): void
    {
        $this->reason_for_change = $reason_for_change;
    }

    public function getCreatedAt(): DateTime
    {
        return $this->created_at;
    }
}
