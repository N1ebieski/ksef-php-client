<?php

declare(strict_types=1);

namespace N1ebieski\KSEFClient\Contracts\Resources\Tokens;

use N1ebieski\KSEFClient\Contracts\HttpClient\ResponseInterface;
use N1ebieski\KSEFClient\Contracts\Resources\Tokens\Rev2\Rev2ResourceInterface;
use N1ebieski\KSEFClient\Requests\Tokens\Approve\ApproveRequest;
use N1ebieski\KSEFClient\Requests\Tokens\Create\CreateRequest;
use N1ebieski\KSEFClient\Requests\Tokens\List\ListRequest;
use N1ebieski\KSEFClient\Requests\Tokens\Revoke\RevokeRequest;
use N1ebieski\KSEFClient\Requests\Tokens\Status\StatusRequest;

interface TokensResourceInterface
{
    public function rev2(): Rev2ResourceInterface;

    public function limits(): ResponseInterface;

    /**
     * @param CreateRequest|array<string, mixed> $request
     *
     * @deprecated This endpoint will be removed on 2027-09-30. Use rev2()->create() instead.
     * @see Rev2ResourceInterface::create()
     */
    public function create(CreateRequest | array $request): ResponseInterface;

    /**
     * @param ListRequest|array<string, mixed> $request
     *
     * @deprecated This endpoint will be removed on 2027-09-30. Use rev2()->list() instead.
     * @see Rev2ResourceInterface::list()
     */
    public function list(ListRequest | array $request): ResponseInterface;

    /**
     * @param StatusRequest|array<string, mixed> $request
     *
     * @deprecated This endpoint will be removed on 2027-09-30. Use rev2()->status() instead.
     * @see Rev2ResourceInterface::status()
     */
    public function status(StatusRequest | array $request): ResponseInterface;

    /**
     * @param RevokeRequest|array<string, mixed> $request
     */
    public function revoke(RevokeRequest | array $request): ResponseInterface;

    /**
     * @param ApproveRequest|array<string, mixed> $request
     */
    public function approve(ApproveRequest | array $request): ResponseInterface;
}
