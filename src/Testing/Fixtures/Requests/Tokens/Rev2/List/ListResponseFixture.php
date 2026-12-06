<?php

declare(strict_types=1);

namespace N1ebieski\KSEFClient\Testing\Fixtures\Requests\Tokens\Rev2\List;

use N1ebieski\KSEFClient\Testing\Fixtures\Requests\AbstractResponseFixture;

final class ListResponseFixture extends AbstractResponseFixture
{
    public int $statusCode = 200;

    /**
     * @var array<string, mixed>
     */
    public array $data = [
        'continuationToken' => 'continuationToken',
        'tokens' => [
            [
                'referenceNumber' => '20270115-EC-2DD3AFF000-A6B7F19A95-6E',
                'authorIdentifier' => [
                    'type' => [
                        'code' => 'Nip',
                        'rawCode' => 'Nip',
                        'displayName' => 'Nip',
                    ],
                    'value' => '5265877635',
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
                'dateCreated' => '2027-01-15T13:20:52.9919681+00:00',
                'validFrom' => '2027-01-15T13:20:52.9919681+00:00',
                'validTo' => '2027-04-15T13:20:52.9919681+00:00',
                'status' => [
                    'code' => 'Active',
                    'rawCode' => 'Active',
                    'displayName' => 'Token aktywny',
                ],
            ],
        ],
    ];
}
