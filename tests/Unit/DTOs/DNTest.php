<?php

declare(strict_types=1);

namespace N1ebieski\KSEFClient\Tests\Unit\DTOs;

use N1ebieski\KSEFClient\Contracts\CSRInterface;
use N1ebieski\KSEFClient\DTOs\DN;
use N1ebieski\KSEFClient\Factories\CSRFactory;
use N1ebieski\KSEFClient\ValueObjects\InternalId;
use N1ebieski\KSEFClient\ValueObjects\NIP;
use N1ebieski\KSEFClient\ValueObjects\PeppolId;

dataset('organizational unit identifiers', [
    [new NIP('5265877635'), 'nip-5265877635'],
    [new InternalId('5265877635-12345'), 'internalid-5265877635-12345'],
    [new PeppolId('PPL123456'), 'peppolid-PPL123456'],
]);

test('converts organizational unit identifiers to the CSR OU format', function (CSRInterface $identifier, string $expected): void {
    $dn = new DN(
        commonName: 'Test certificate',
        countryName: 'PL',
        organizationalUnitName: $identifier
    );

    expect($dn->toArray())->toHaveKey('organizationalUnitName', $expected);
})->with('organizational unit identifiers');

test('omits an unspecified organizational unit name', function (): void {
    $dn = new DN(commonName: 'Test certificate', countryName: 'PL');

    expect($dn->toArray())->not->toHaveKey('organizationalUnitName');
});

test('includes the organizational unit name in the generated CSR', function (): void {
    $csr = CSRFactory::make(new DN(
        commonName: 'Test certificate',
        countryName: 'PL',
        organizationalUnitName: new NIP('5265877635')
    ));

    expect(openssl_csr_get_subject($csr->raw))->toHaveKey('OU', 'nip-5265877635');
});
