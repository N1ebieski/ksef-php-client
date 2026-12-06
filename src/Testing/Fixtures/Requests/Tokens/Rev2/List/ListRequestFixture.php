<?php

declare(strict_types=1);

namespace N1ebieski\KSEFClient\Testing\Fixtures\Requests\Tokens\Rev2\List;

use N1ebieski\KSEFClient\Testing\Fixtures\Requests\AbstractRequestFixture;

final class ListRequestFixture extends AbstractRequestFixture
{
    /**
     * @var array<string, mixed>
     */
    public array $data = [
        'continuationToken' => 'continuationToken',
        'status' => [
            'AwaitingApproval',
            'ApprovalExpired',
            'Expired',
        ],
        'description' => 'valid token description',
        'authorIdentifier' => '5265877635',
        'authorIdentifierType' => 'Nip',
        'validFrom' => '2027-01-15T13:20:52+00:00',
        'validTo' => '2027-04-15T13:20:52+00:00',
        'pageSize' => 10,
    ];
}
