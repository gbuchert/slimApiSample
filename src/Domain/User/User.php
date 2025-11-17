<?php

namespace App\Domain\User;

use App\Domain\PointsLog\PointsLog;
use DateTime;
use Doctrine\ORM\Mapping\Column;
use Doctrine\ORM\Mapping\Entity;
use Doctrine\ORM\Mapping\GeneratedValue;
use Doctrine\ORM\Mapping\Id;
use Doctrine\ORM\Mapping\Table;
use Doctrine\ORM\Mapping\UniqueConstraint;
use Doctrine\ORM\Mapping\OneToMany;
use Doctrine\Common\Collections\Collection;

#[Entity, Table(name: 'users')]
#[UniqueConstraint(name: 'email', columns: ["email"])]
final class User {
    #[Id, Column(type: 'integer'), GeneratedValue(strategy: 'AUTO')]
    public int $id;

    #[Column(type: 'string', length: 255)]
    public string $first_name;

    #[Column(type: 'string', length: 255)]
    public string $last_name;

    #[Column(type: 'string', length: 255)]
    public string $email;

    #[Column(type: 'integer')]
    public int $points_balance;

    #[OneToMany(targetEntity: PointsLog::class, mappedBy: 'user', cascade: ["all"], fetch: 'LAZY')]
    public Collection $points_log;

    #[Column(type: 'datetime')]
    public DateTime $created_at;

    public function __construct(
        $first_name,
        $last_name,
        $email
    ) {
        $this->first_name = $first_name;
        $this->last_name = $last_name;
        $this->email = $email;
        $this->points_balance = 0;
        $this->created_at = new DateTime();
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getFirstName(): string
    {
        return $this->first_name;
    }

    public function setFirstName(string $first_name): void
    {
        $this->first_name = $first_name;
    }

    public function getLastName(): string
    {
        return $this->last_name;
    }

    public function setLastName(string $last_name): void
    {
        $this->last_name = $last_name;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function getPointsBalance(): int
    {
        return $this->points_balance;
    }

    public function setPointsBalance(int $points_balance): void
    {
        $this->points_balance = $points_balance;
    }

    public function getCreatedAt(): ?DateTime
    {
        return $this->created_at;
    }

    public function setCreatedAt(DateTime $created_at): void
    {
        $this->created_at = $created_at;
    }

    public function getPointsLog(): Collection
    {
        return $this->points_log;
    }
    public function onPrePersist(): void
    {
        $this->created_at = new DateTime();
    }
}
