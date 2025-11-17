<?php declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use App\Domain\User\User;
use App\Domain\User\UserNotFoundException;
use App\Domain\User\UserRepository;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\EntityRepository;

class DatabaseUserRepository implements UserRepository
{
    private readonly EntityRepository $repository;

    public function __construct(
        private readonly EntityManager $entity_manager,
    ) {
        $this->repository = $entity_manager->getRepository(User::class);
    }

    /**
     * {@inheritdoc}
     */
    public function findUserOfId($id): User
    {
        $user = $this->repository->find($id);

        if ($user === null) {
            throw new UserNotFoundException();
        }

        return $user;
    }

    /**
     * {@inheritdoc}
     */
    public function findAll(): array
    {
        return $this->repository->findAll();
    }

    public function add(User $user): void
    {
        $this->entity_manager->persist($user);
        $this->entity_manager->flush();
    }

    public function update(User $user): void
    {
        $this->entity_manager->persist($user);
        $this->entity_manager->flush();
    }

    public function delete(User $user): void
    {
        $this->entity_manager->remove($user);
        $this->entity_manager->flush();
    }
}
