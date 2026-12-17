<?php

declare(strict_types=1);

namespace N1ebieski\KSEFClient\Tests\Feature\Resources\InternalIds;

use N1ebieski\KSEFClient\Factories\InternalIdFactory;
use N1ebieski\KSEFClient\Support\Env;
use N1ebieski\KSEFClient\Tests\Feature\AbstractTestCase;
use N1ebieski\KSEFClient\ValueObjects\AccessToken;
use N1ebieski\KSEFClient\ValueObjects\NIP;

/** @var AbstractTestCase $this */

test('create or update internal id for NIP_4, authenticate with the seal and revoke sessions', function (): void {
    /** @var AbstractTestCase $this */
    $nip = NIP::from(Env::string('NIP_4'));
    $certificatePath = Env::string('CERTIFICATE_PATH_4');
    $certificatePassphrase = Env::string('CERTIFICATE_PASSPHRASE_4');
    $client = $this->createClient(
        identifier: $nip,
        certificatePath: $certificatePath,
        certificatePassphrase: $certificatePassphrase
    );
    $internalId = InternalIdFactory::make($nip, '9876');
    $sessionsToRevoke = [$client];

    try {
        /** @var object{internalIds: array<int, object{id: string, name: string, dateCreated: string}>, continuationToken: string} $queryResponse */
        $queryResponse = $client->internalIds()->query([
            'id' => $internalId->value,
        ])->object();

        $internalIdExists = array_any(
            $queryResponse->internalIds,
            fn (object $item): bool => $item->id === $internalId->value
        );

        $name = 'Internal IDs integration test';

        $response = $internalIdExists
            ? $client->internalIds()->update([
                'internalId' => $internalId,
                'name' => $name,
            ])
            : $client->internalIds()->create([
                'id' => $internalId,
                'name' => $name,
            ]);

        expect($response->status())->toBe(204);

        /** @var object{internalIds: array<int, object{id: string, name: string, dateCreated: string}>, continuationToken: string} $updatedQueryResponse */
        $updatedQueryResponse = $client->internalIds()->query([
            'id' => $internalId->value,
            'name' => $name,
        ])->object();

        expect($updatedQueryResponse->internalIds)->not()->toBeEmpty();

        $internalIdClient = $this->createClient(
            identifier: $internalId,
            certificatePath: $certificatePath,
            certificatePassphrase: $certificatePassphrase
        );
        $sessionsToRevoke[] = $internalIdClient;

        expect($internalIdClient->getAccessToken())->toBeInstanceOf(AccessToken::class);
    } finally {
        foreach ($sessionsToRevoke as $session) {
            $this->revokeCurrentSession($session);
        }
    }
})->skip(
    ! Env::hasFile('CERTIFICATE_PATH_4'),
    'The certificate file at the path configured by CERTIFICATE_PATH_4 is unavailable.'
);
