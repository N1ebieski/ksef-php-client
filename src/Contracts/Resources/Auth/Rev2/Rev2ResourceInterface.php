<?php

declare(strict_types=1);

namespace N1ebieski\KSEFClient\Contracts\Resources\Auth\Rev2;

use N1ebieski\KSEFClient\Contracts\HttpClient\ResponseInterface;
use N1ebieski\KSEFClient\Requests\Auth\Rev2\Status\StatusRequest;

interface Rev2ResourceInterface
{
    /**
     * @param StatusRequest|array<string, mixed> $request
     */
    public function status(StatusRequest | array $request): ResponseInterface;
}
