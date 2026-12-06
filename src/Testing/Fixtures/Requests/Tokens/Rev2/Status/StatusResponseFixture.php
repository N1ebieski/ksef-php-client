<?php

declare(strict_types=1);

namespace N1ebieski\KSEFClient\Testing\Fixtures\Requests\Tokens\Rev2\Status;

use N1ebieski\KSEFClient\Testing\Fixtures\Requests\AbstractResponseFixture;

final class StatusResponseFixture extends AbstractResponseFixture
{
    public int $statusCode = 200;

    /**
     * @var array<string, mixed>
     */
    public array $data = [
        'referenceNumber' => '20251001-EC-220B0CE000-E228129563-96',
        'authorIdentifier' => [
            'type' => [
                'code' => 'Nip',
                'rawCode' => 'Nip',
                'displayName' => 'Nip',
            ],
            'value' => '7762811692',
        ],
        'contextIdentifier' => [
            'type' => [
                'code' => 'Nip',
                'rawCode' => 'Nip',
                'displayName' => 'Nip',
            ],
            'value' => '5265877635',
        ],
        'description' => 'Wystawianie i przeglądanie faktur.',
        'requestedPermissions' => [
            [
                'code' => 'InvoiceRead',
                'rawCode' => 'InvoiceRead',
                'displayName' => 'Przeglądanie faktur',
            ],
            [
                'code' => 'InvoiceWrite',
                'rawCode' => 'InvoiceWrite',
                'displayName' => 'Wystawianie faktur',
            ],
        ],
        'dateCreated' => '2026-11-10T12:23:56.0154302+00:00',
        'validFrom' => '2026-11-14T09:48:26.8700925+00:00',
        'validTo' => '2026-11-20T09:48:26.8700925+00:00',
        'status' => [
            'code' => 'Pending',
            'rawCode' => 'Pending',
            'displayName' => 'Token w trakcie aktywacji',
        ],
    ];
}
