<?php

declare(strict_types=1);

namespace N1ebieski\KSEFClient\DTOs;

use N1ebieski\KSEFClient\Contracts\CSRInterface;
use N1ebieski\KSEFClient\Support\AbstractDTO;
use N1ebieski\KSEFClient\Support\Arr;
use N1ebieski\KSEFClient\Support\Optional;
use N1ebieski\KSEFClient\ValueObjects\Support\KeyType;

final class DN extends AbstractDTO
{
    public function __construct(
        public readonly string $commonName,
        public readonly string $countryName,
        public readonly Optional | string $givenName = new Optional(),
        public readonly Optional | string $surname = new Optional(),
        public readonly Optional | string $serialNumber = new Optional(),
        public readonly Optional | string $uniqueIdentifier = new Optional(),
        public readonly Optional | string $organizationName = new Optional(),
        public readonly Optional | string $organizationIdentifier = new Optional(),
        public readonly Optional | string | CSRInterface $organizationalUnitName = new Optional(),
    ) {
    }

    /**
     * @param array<int, string> $keyTypeExcept
     * @param array<int, string> $only
     * @return array<string|int, mixed>
     */
    public function toArray(
        KeyType $keyType = KeyType::Camel,
        array $keyTypeExcept = ['p_', 'uu_id'],
        array $only = []
    ): array {
        $data = get_object_vars($this);

        if ($this->organizationalUnitName instanceof CSRInterface) {
            $data['organizationalUnitName'] = $this->organizationalUnitName->toCSR();
        }

        return Arr::normalize($data, $keyType, $keyTypeExcept, $only);
    }
}
