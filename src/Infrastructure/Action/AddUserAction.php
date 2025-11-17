<?php declare(strict_types=1);

namespace App\Infrastructure\Action;

use App\Domain\User\User;
use Assert\Assert;
use Psr\Http\Message\ResponseInterface as Response;

class AddUserAction extends UserAction
{
    /**
     * {@inheritdoc}
     */
    protected function action(): Response
    {
        $data = (array) $this->request->getParsedBody();

        $errors = [];

        if (empty($data['first_name']) || strlen($data['first_name']) > 255) {
            $errors['first_name'] = 'First name is required and cannot be longer than 255 characters.';
        }

        if (empty($data['last_name']) || strlen($data['last_name']) > 255) {
            $errors['last_name'] = 'Last name is required and cannot be longer than 255 characters.';
        }

        if (empty($data['email']) || strlen($data['email']) > 255) {
            $errors['email'] = 'Email is required and cannot be longer than 255 characters.';
        }

        if (count($errors) > 0) {
            return $this->respondWithData($errors, 400);
        }

        $user = new User(
            $data['first_name'],
            $data['last_name'],
            $data['email']
        );

        $this->logger->info(sprintf('User with email `%s` was added.', $user->getEmail()));

        $this->user_repository->add($user);

        return $this->respondWithData($user, 201);
    }
}
