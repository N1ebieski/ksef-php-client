<?php

declare(strict_types=1);

namespace N1ebieski\KSEFClient\Testing\Fixtures\Requests\InternalIds\Query;

use N1ebieski\KSEFClient\Testing\Fixtures\Requests\AbstractResponseFixture;

final class QueryResponseFixture extends AbstractResponseFixture
{
    public int $statusCode = 200;

    /**
     * @var array<string, mixed>
     */
    public array $data = [
        'internalIds' => [
            [
                'id' => '1234567890-12345',
                'name' => 'Testing internalId',
                'dateCreated' => '2026-11-18T10:15:30+00:00',
            ],
        ],
        'continuationToken' => 'nextContinuationToken',
    ];
}
