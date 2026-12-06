<?php

declare(strict_types=1);

namespace N1ebieski\KSEFClient\Testing\Fixtures\Requests\InternalIds\Query;

use N1ebieski\KSEFClient\Testing\Fixtures\Requests\AbstractRequestFixture;

final class QueryRequestFixture extends AbstractRequestFixture
{
    /**
     * @var array<string, mixed>
     */
    public array $data = [
        'id' => '1234567890-12345',
        'name' => 'Testing internalId',
        'pageSize' => 10,
        'continuationToken' => 'continuationToken',
    ];
}
