<?php

declare(strict_types=1);

namespace N1ebieski\KSEFClient\Contracts\Resources\Auth\Sessions;

use N1ebieski\KSEFClient\Contracts\HttpClient\ResponseInterface;
use N1ebieski\KSEFClient\Contracts\Resources\Auth\Sessions\Rev2\Rev2ResourceInterface;
use N1ebieski\KSEFClient\Requests\Auth\Sessions\List\ListRequest;
use N1ebieski\KSEFClient\Requests\Auth\Sessions\Revoke\RevokeRequest;

interface SessionsResourceInterface
{
    public function rev2(): Rev2ResourceInterface;

    /**
     * @param ListRequest|array<string, mixed> $request
     *
     * @deprecated This endpoint will be removed on 2027-06-15. Use rev2()->list() instead.
     * @see Rev2ResourceInterface::list()
     */
    public function list(ListRequest | array $request = []): ResponseInterface;

    public function revokeCurrent(): ResponseInterface;

    /**
     * @param RevokeRequest|array<string, mixed> $request
     */
    public function revoke(RevokeRequest | array $request): ResponseInterface;
}
