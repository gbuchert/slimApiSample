<?php declare(strict_types=1);

namespace App\Infrastructure\Action;

use Psr\Http\Message\ResponseInterface as Response;

class DeleteUserAction extends UserAction
{
    /**
     * {@inheritdoc}
     */
    protected function action(): Response
    {
        $user_id = $this->resolveArg('id');

        $user = $this->user_repository->findUserOfId($user_id);

        $this->user_repository->delete($user);

        $success_message = sprintf('User of id `%s` was deleted.', $user_id);

        $this->logger->info($success_message);

        return $this->respondWithData([$success_message]);
    }
}
