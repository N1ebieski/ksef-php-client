<?php

declare(strict_types=1);

namespace N1ebieski\KSEFClient\Testing\Fixtures\Requests\Tokens\Rev2\Create;

use N1ebieski\KSEFClient\Testing\Fixtures\Requests\AbstractRequestFixture;

final class CreateRequestFixture extends AbstractRequestFixture
{
    /**
     * @var array<string, mixed>
     */
    public array $data = [
        'permissions' => [
            'InvoiceRead',
            'InvoiceWrite',
        ],
        'description' => 'Token valid for a defined period',
        'validFrom' => '2027-01-01T00:00:00+00:00',
        'validTo' => '2027-04-01T00:00:00+00:00',
    ];
}
