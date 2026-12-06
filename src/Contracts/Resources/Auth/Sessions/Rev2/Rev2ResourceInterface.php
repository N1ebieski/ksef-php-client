<?php

declare(strict_types=1);

namespace N1ebieski\KSEFClient\Contracts\Resources\Auth\Sessions\Rev2;

use N1ebieski\KSEFClient\Contracts\HttpClient\ResponseInterface;
use N1ebieski\KSEFClient\Requests\Auth\Sessions\Rev2\List\ListRequest;

interface Rev2ResourceInterface
{
    /**
     * @param ListRequest|array<string, mixed> $request
     */
    public function list(ListRequest | array $request = []): ResponseInterface;
}
