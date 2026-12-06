<?php

declare(strict_types=1);

namespace N1ebieski\KSEFClient\Contracts\Resources\InternalIds;

use N1ebieski\KSEFClient\Contracts\HttpClient\ResponseInterface;
use N1ebieski\KSEFClient\Requests\InternalIds\Create\CreateRequest;
use N1ebieski\KSEFClient\Requests\InternalIds\Query\QueryRequest;
use N1ebieski\KSEFClient\Requests\InternalIds\Update\UpdateRequest;

interface InternalIdsResourceInterface
{
    /**
     * @param CreateRequest|array<string, mixed> $request
     */
    public function create(CreateRequest | array $request): ResponseInterface;

    /**
     * @param UpdateRequest|array<string, mixed> $request
     */
    public function update(UpdateRequest | array $request): ResponseInterface;

    /**
     * @param QueryRequest|array<string, mixed> $request
     */
    public function query(QueryRequest | array $request): ResponseInterface;
}
