<?php

declare(strict_types=1);

namespace N1ebieski\KSEFClient\Requests\Tokens\Rev2\Create;

use DateTimeInterface;
use N1ebieski\KSEFClient\Contracts\BodyInterface;
use N1ebieski\KSEFClient\Requests\AbstractRequest;
use N1ebieski\KSEFClient\Support\Concerns\HasToBody;
use N1ebieski\KSEFClient\Support\Optional;
use N1ebieski\KSEFClient\ValueObjects\Requests\Tokens\TokenPermissionType;

final class CreateRequest extends AbstractRequest implements BodyInterface
{
    use HasToBody;

    /**
     * @param array<int, TokenPermissionType> $permissions
     */
    public function __construct(
        public readonly array $permissions,
        public readonly string $description,
        public readonly Optional | DateTimeInterface $validFrom = new Optional(),
        public readonly Optional | DateTimeInterface $validTo = new Optional(),
    ) {
    }
}
