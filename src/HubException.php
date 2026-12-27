<?php

declare(strict_types=1);

namespace BlackSheep\Hub;

/** The API said no, or could not be reached (then status is 0 and errorCode is "connection"). */
final class HubException extends \RuntimeException
{
    public function __construct(
        string $message,
        public readonly int $status = 0,
        public readonly string $errorCode = 'connection',
        public readonly ?string $field = null,
        public readonly ?string $requestId = null,
    ) {
        parent::__construct($message, $status);
    }
}
