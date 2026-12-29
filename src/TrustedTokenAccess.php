<?php

declare(strict_types=1);

namespace OhAuthCat;

/** A trusted-token profile with the OhAuthCat access token issued for it. */
final class TrustedTokenAccess
{
    /** @internal */
    public function __construct(
        public readonly Models\TrustedTokenProfile $profile,
        public readonly string $accessToken,
        public readonly string $tokenType,
        public readonly int $expiresIn,
    ) {
    }

    /**
     * var_dump() and print_r() never show the tokens.
     *
     * @return array<string, int|string>
     */
    public function __debugInfo(): array
    {
        return ['expiresIn' => $this->expiresIn];
    }
}
