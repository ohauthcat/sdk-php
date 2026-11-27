<?php

declare(strict_types=1);

namespace OhAuthCat;

/**
 * Thrown by a transport; $timedOut marks a timeout, $neverSent a failure before the request
 * could reach the server (DNS lookup, connection refused), which is safe to resend.
 */
final class TransportException extends \RuntimeException
{
    public function __construct(string $message, public readonly bool $timedOut = false, public readonly bool $neverSent = false)
    {
        parent::__construct($message);
    }
}
