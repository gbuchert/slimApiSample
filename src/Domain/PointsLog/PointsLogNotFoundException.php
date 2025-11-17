<?php declare(strict_types=1);

namespace App\Domain\PointsLog;

use App\Domain\Common\DomainException\DomainRecordNotFoundException;
use Throwable;

class PointsLogNotFoundException extends DomainRecordNotFoundException
{
    public function __construct(
        $message = 'The points log you requested does not exist.',
        $code = 0,
        ?Throwable $previous = null,
    ) {
        parent::__construct($message, $code, $previous);
    }
}
