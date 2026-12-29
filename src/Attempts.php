<?php

declare(strict_types=1);

namespace OhAuthCat;

/**
 * Retry state of one request. Only tries on the primary host are counted; tries on the standby
 * never use up a retry. All tries share one deadline.
 *
 * @internal
 */
final class Attempts
{
    public int $spent = 0;
    /** The last try failed before a connection existed, so nothing was sent. */
    public bool $unreached = false;
    /** Retry-After of the last response. */
    public ?string $retryAfter = null;
    /** The standby failed this request: stay on the primary. */
    public bool $standbyFailed = false;
    public ?OhAuthCatException $primaryError = null;
    private ?string $primaryHeader = null;
    private readonly float $deadline;

    /** @param \Closure(): float $clock monotonic seconds */
    public function __construct(public readonly int $retries, float $timeout, private readonly \Closure $clock)
    {
        $this->deadline = $clock() + $timeout;
    }

    public function remaining(): float
    {
        return max(0.0, $this->deadline - ($this->clock)());
    }

    public function begin(): void
    {
        $this->unreached = false;
        $this->retryAfter = null;
    }

    public function primaryFailed(OhAuthCatException $error): void
    {
        $this->primaryError = $error;
        $this->primaryHeader = $this->retryAfter;
    }

    /** Seconds before the next try on the primary; throws its error when none is left. */
    public function next(): float
    {
        if ($this->primaryError === null) {
            return 0.0; // the primary has not been tried yet
        }
        $status = $this->primaryError->status;
        $delay = OhAuthCatClient::retryDelay($this->primaryHeader, $this->spent);
        if ($this->spent >= $this->retries
            || ($status >= 520 && $status <= 539 && !OhAuthCatClient::retryableStatus($status, null))
            || $delay >= $this->remaining()) {
            throw $this->primaryError;
        }
        $this->spent++;
        return $delay;
    }
}
