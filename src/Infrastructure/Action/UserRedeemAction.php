<?php declare(strict_types=1);

namespace App\Infrastructure\Action;

use App\Domain\PointsLog\PointsLog;
use Assert\Assert;
use Psr\Http\Message\ResponseInterface as Response;

class UserRedeemAction extends UserAction
{
    /**
     * {@inheritdoc}
     */
    protected function action(): Response
    {
        $user_id = $this->resolveArg('id');
        $data = (array) $this->request->getParsedBody();

        $errors = [];

        if (empty($data['points']) || !is_numeric($data['points']) || ($data['points'] < 0 || $data['points'] > PHP_INT_MAX)) {
            $errors['points'] = 'Points value is required and must be a positive number.';
        }

        if (empty($data['reason_for_change']) || strlen($data['reason_for_change']) > 255) {
            $errors['reason_for_change'] = 'Reason for change is required and cannot be longer than 255 characters.';
        }

        $user = $this->user_repository->findUserOfId($user_id);

        $current_points = $user->getPointsBalance();

        if ($current_points < $data['points']) {
            $errors['points'] = 'User does not have enough points to redeem.';
        }

        if (count($errors) > 0) {
            return $this->respondWithData($errors, 400);
        }

        $new_points_value = $current_points - $data['points'];
        $user->setPointsBalance($new_points_value);

        $this->user_repository->update($user);

        $points_log = new PointsLog(
            $data['points'] * -1,
            $data['reason_for_change'],
            $user
        );

        $this->points_log_repository->add($points_log);

        $this->logger->info(sprintf('User of id `%s` has redeemed `%u` points.', $user_id, $data['points']));

        return $this->respondWithData([$user]);
    }
}
