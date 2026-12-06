<?php

declare(strict_types=1);

namespace N1ebieski\KSEFClient\Testing\Fixtures\Requests\Auth\Sessions\Rev2\List;

use N1ebieski\KSEFClient\Testing\Fixtures\Requests\AbstractResponseFixture;

final class ListResponseFixture extends AbstractResponseFixture
{
    public int $statusCode = 200;

    /**
     * @var array<string, mixed>
     */
    public array $data = [
        'continuationToken' => 'continuationToken',
        'items' => [
            [
                'referenceNumber' => '20251010-AU-19F5E39000-39B5B182BA-B8',
                'isCurrent' => false,
                'startDate' => '2025-10-11T12:23:56.0154302+00:00',
                'authenticationMethodInfo' => [
                    'category' => [
                        'code' => 'XadesSignature',
                        'rawCode' => 'XadesSignature',
                        'displayName' => 'Podpis XAdES',
                    ],
                    'code' => 'xades.qualified-seal',
                    'displayName' => 'Pieczęć kwalifikowana',
                ],
                'status' => [
                    'code' => 200,
                    'description' => 'Uwierzytelnianie zakończone sukcesem',
                ],
                'isTokenRedeemed' => true,
                'refreshTokenValidUntil' => '2025-11-28T09:22:13.388+00:00',
            ],
        ],
    ];
}
