<?php

declare(strict_types=1);

use N1ebieski\KSEFClient\ClientBuilder;
use N1ebieski\KSEFClient\Contracts\Resources\ClientResourceInterface;
use N1ebieski\KSEFClient\Support\Env;
use N1ebieski\KSEFClient\Support\Utility;
use N1ebieski\KSEFClient\Tests\Feature\AbstractTestCase;
use N1ebieski\KSEFClient\ValueObjects\AccessToken;
use N1ebieski\KSEFClient\ValueObjects\Mode;
use N1ebieski\KSEFClient\ValueObjects\RefreshToken;
use N1ebieski\KSEFClient\ValueObjects\Requests\Tokens\Rev2\TokenStatusFilterRev2;

function waitForKsefTokenStatus(
    ClientResourceInterface $client,
    string $referenceNumber,
    TokenStatusFilterRev2 $expectedStatus
): object {
    /** @var object{status: object{code: string}} $response */
    $response = Utility::retry(function (int $attempts) use ($client, $referenceNumber, $expectedStatus) {
        /** @var object{status: object{code: string}} $statusResponse */
        $statusResponse = $client->tokens()->rev2()->status([
            'referenceNumber' => $referenceNumber,
        ])->object();

        try {
            expect($statusResponse->status->code)->toBe($expectedStatus->value);

            return $statusResponse;
        } catch (Throwable $exception) {
            if ($attempts > 5) {
                throw $exception;
            }
        }

        return null;
    });

    return $response;
}

/** @var AbstractTestCase $this */

test('approving a rev2 KSeF token activates it and allows token authorization', function (): void {
    /** @var AbstractTestCase $this */
    $certificateClient = $this->createClient();
    $clientsToRevoke = [$certificateClient];
    $tokenReferenceNumbers = [];

    try {
        $permissions = ['InvoiceRead', 'InvoiceWrite', 'CredentialsManage'];

        /** @var object{token: string, referenceNumber: string} $firstTokenResponse */
        $firstTokenResponse = $certificateClient->tokens()->rev2()->create([
            'permissions' => $permissions,
            'description' => 'rev2-initial-' . bin2hex(random_bytes(6)),
        ])->object();

        $tokenReferenceNumbers['initial'] = $firstTokenResponse->referenceNumber;

        waitForKsefTokenStatus(
            $certificateClient,
            $tokenReferenceNumbers['initial'],
            TokenStatusFilterRev2::Active
        );

        $firstTokenClient = (new ClientBuilder())
            ->withMode(Mode::Test)
            ->withIdentifier(Env::string('NIP_1'))
            ->withKsefToken($firstTokenResponse->token)
            ->build();

        $clientsToRevoke[] = $firstTokenClient;

        expect($firstTokenClient->getAccessToken())->toBeInstanceOf(AccessToken::class);

        /** @var object{token: string, referenceNumber: string} $secondTokenResponse */
        $secondTokenResponse = $firstTokenClient->tokens()->rev2()->create([
            'permissions' => $permissions,
            'description' => 'rev2-awaiting-approval-' . bin2hex(random_bytes(6)),
        ])->object();

        $tokenReferenceNumbers['awaitingApproval'] = $secondTokenResponse->referenceNumber;

        waitForKsefTokenStatus(
            $firstTokenClient,
            $tokenReferenceNumbers['awaitingApproval'],
            TokenStatusFilterRev2::AwaitingApproval
        );

        expect($certificateClient->tokens()->approve([
            'referenceNumber' => $tokenReferenceNumbers['awaitingApproval'],
        ])->status())->toBe(204);

        waitForKsefTokenStatus(
            $certificateClient,
            $tokenReferenceNumbers['awaitingApproval'],
            TokenStatusFilterRev2::Active
        );

        $secondTokenClient = (new ClientBuilder())
            ->withMode(Mode::Test)
            ->withIdentifier(Env::string('NIP_1'))
            ->withKsefToken($secondTokenResponse->token)
            ->build();

        $clientsToRevoke[] = $secondTokenClient;

        $accessToken = $secondTokenClient->getAccessToken();
        $refreshToken = $secondTokenClient->getRefreshToken();

        expect($accessToken)->toBeInstanceOf(AccessToken::class);
        expect($accessToken?->validUntil)->toBeGreaterThan(new DateTimeImmutable());

        expect($refreshToken)->toBeInstanceOf(RefreshToken::class);
        expect($refreshToken?->validUntil)->toBeGreaterThan(new DateTimeImmutable('+6 days'));
    } finally {
        foreach (array_reverse($tokenReferenceNumbers) as $referenceNumber) {
            $this->revokeKsefToken($referenceNumber);
        }

        foreach (array_reverse($clientsToRevoke) as $clientToRevoke) {
            $this->revokeCurrentSession($clientToRevoke);
        }
    }
});
