<?php

declare(strict_types=1);

namespace N1ebieski\KSEFClient\Contracts\Resources\Tokens\Rev2;

use N1ebieski\KSEFClient\Contracts\HttpClient\ResponseInterface;
use N1ebieski\KSEFClient\Requests\Tokens\Rev2\Create\CreateRequest;
use N1ebieski\KSEFClient\Requests\Tokens\Rev2\List\ListRequest;
use N1ebieski\KSEFClient\Requests\Tokens\Rev2\Status\StatusRequest;

interface Rev2ResourceInterface
{
    /**
     * @param CreateRequest|array<string, mixed> $request
     */
    public function create(CreateRequest | array $request): ResponseInterface;

    /**
     * @param ListRequest|array<string, mixed> $request
     */
    public function list(ListRequest | array $request): ResponseInterface;

    /**
     * @param StatusRequest|array<string, mixed> $request
     */
    public function status(StatusRequest | array $request): ResponseInterface;
}
