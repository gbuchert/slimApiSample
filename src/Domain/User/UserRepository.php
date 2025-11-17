<?php declare(strict_types=1);

namespace App\Domain\User;

interface UserRepository
{
    /**
     * @return User[]
     */
    public function findAll(): array;

    /**
     * @throws UserNotFoundException
     */
    public function findUserOfId($id): User;

    public function add(User $user): void;

    public function update(User $user): void;

    public function delete(User $user): void;
}
