<?php

declare(strict_types=1);

namespace N1ebieski\KSEFClient\Testing\Fixtures\Requests\Auth\Rev2\Status;

use N1ebieski\KSEFClient\Testing\Fixtures\Requests\AbstractResponseFixture;

final class StatusResponseFixture extends AbstractResponseFixture
{
    public int $statusCode = 200;

    /**
     * @var array<string, mixed>
     */
    public array $data = [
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
    ];
}
