<?php

declare(strict_types=1);

namespace N1ebieski\KSEFClient\DTOs;

use N1ebieski\KSEFClient\Support\AbstractDTO;
use N1ebieski\KSEFClient\Support\Optional;
use N1ebieski\KSEFClient\ValueObjects\InternalId;
use N1ebieski\KSEFClient\ValueObjects\NIP;
use N1ebieski\KSEFClient\ValueObjects\PeppolId;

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
        public readonly Optional | NIP | InternalId | PeppolId $organizationalUnitName = new Optional(),
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function toCSR(): array
    {
        /** @var array<string, mixed> $data */
        $data = $this->toArray();

        if ( ! $this->organizationalUnitName instanceof Optional) {
            $data['organizationalUnitName'] = sprintf(
                '%s-%s',
                strtolower($this->organizationalUnitName->getType()),
                (string) $this->organizationalUnitName
            );
        }

        return $data;
    }
}
