<?php

declare(strict_types=1);

namespace N1ebieski\KSEFClient\Tests\Feature\Resources\Certificates\Enrollments;

use N1ebieski\KSEFClient\Actions\ConvertPemToDer\ConvertPemToDerAction;
use N1ebieski\KSEFClient\Actions\ConvertPemToDer\ConvertPemToDerHandler;
use N1ebieski\KSEFClient\DTOs\DN;
use N1ebieski\KSEFClient\Factories\CSRFactory;
use N1ebieski\KSEFClient\Support\Env;
use N1ebieski\KSEFClient\Support\Utility;
use N1ebieski\KSEFClient\Tests\Feature\AbstractTestCase;
use N1ebieski\KSEFClient\ValueObjects\NIP;
use RuntimeException;
use Throwable;

/** @var AbstractTestCase $this */

test('enrolls a certificate restricted to an organizational unit', function (): void {
    /** @var AbstractTestCase $this */
    $client = $this->createClient(
        identifier: Env::string('NIP_2'),
        certificatePath: Env::string('CERTIFICATE_PATH_2'),
        certificatePassphrase: Env::string('CERTIFICATE_PASSPHRASE_2')
    );

    try {
        $organizationalUnitName = NIP::from(Env::string('NIP_2'));

        $dataResponse = $client->certificates()->enrollments()->data();

        $dn = DN::from($dataResponse->json())->with(['organizationalUnitName' => $organizationalUnitName]);

        $csr = CSRFactory::make($dn);
        $csrToDer = new ConvertPemToDerHandler()->handle(new ConvertPemToDerAction($csr->raw));

        /** @var object{referenceNumber: string} $sendResponse */
        $sendResponse = $client->certificates()->enrollments()->send([
            'certificateName' => 'testing',
            'certificateType' => 'Authentication',
            'csr' => base64_encode($csrToDer),
        ])->object();

        /** @var object{status: object{code: int, description: string}, certificateSerialNumber: string} $statusResponse */
        $statusResponse = Utility::retry(function (int $attempts) use ($client, $sendResponse) {
            /** @var object{status: object{code: int, description: string}, certificateSerialNumber: string} $statusResponse */
            $statusResponse = $client->certificates()->enrollments()->status([
                'referenceNumber' => $sendResponse->referenceNumber,
            ])->object();

            try {
                expect($statusResponse->status->code)->toBe(200);

                return $statusResponse;
            } catch (Throwable $exception) {
                if ($attempts > 2) {
                    throw $exception;
                }
            }
        });

        /** @var object{certificates: array<object{certificateSerialNumber: string, contextIdentifier?: object{type: string, value: string}}>} $queryResponse */
        $queryResponse = $client->certificates()->query([
            'certificateSerialNumber' => $statusResponse->certificateSerialNumber,
        ])->object();

        expect($queryResponse->certificates)->toHaveCount(1);

        $certificate = $queryResponse->certificates[0];

        if ( ! isset($certificate->contextIdentifier)) {
            throw new RuntimeException('Certificate response is missing its context identifier.');
        }

        $contextIdentifier = $certificate->contextIdentifier;

        expect($contextIdentifier->type)->toBe($organizationalUnitName->getType());
        expect($contextIdentifier->value)->toBe((string) $organizationalUnitName);

        $revokeCertificate = $client->certificates()->revoke([
            'certificateSerialNumber' => $statusResponse->certificateSerialNumber,
        ])->status();

        expect($revokeCertificate)->toBe(204);
    } finally {
        $this->revokeCurrentSession($client);
    }
})->skip(
    ! Env::hasFile('CERTIFICATE_PATH_2'),
    'The certificate file at the path configured by CERTIFICATE_PATH_2 is unavailable.'
);
