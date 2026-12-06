<?php

declare(strict_types=1);

namespace N1ebieski\KSEFClient\Resources\InternalIds;

use CuyZ\Valinor\Cache\Cache;
use N1ebieski\KSEFClient\Contracts\Exception\ExceptionHandlerInterface;
use N1ebieski\KSEFClient\Contracts\HttpClient\HttpClientInterface;
use N1ebieski\KSEFClient\Contracts\HttpClient\ResponseInterface;
use N1ebieski\KSEFClient\Contracts\Resources\InternalIds\InternalIdsResourceInterface;
use N1ebieski\KSEFClient\Requests\InternalIds\Create\CreateHandler;
use N1ebieski\KSEFClient\Requests\InternalIds\Create\CreateRequest;
use N1ebieski\KSEFClient\Requests\InternalIds\Query\QueryHandler;
use N1ebieski\KSEFClient\Requests\InternalIds\Query\QueryRequest;
use N1ebieski\KSEFClient\Requests\InternalIds\Update\UpdateHandler;
use N1ebieski\KSEFClient\Requests\InternalIds\Update\UpdateRequest;
use N1ebieski\KSEFClient\Resources\AbstractResource;
use Throwable;

final class InternalIdsResource extends AbstractResource implements InternalIdsResourceInterface
{
    public function __construct(
        private readonly HttpClientInterface $client,
        private readonly ExceptionHandlerInterface $exceptionHandler,
        private readonly ?Cache $valinorCache = null
    ) {
    }

    public function create(CreateRequest | array $request): ResponseInterface
    {
        try {
            if ($request instanceof CreateRequest === false) {
                $request = CreateRequest::from($request, $this->valinorCache);
            }

            return new CreateHandler($this->client)->handle($request);
        } catch (Throwable $throwable) {
            throw $this->exceptionHandler->handle($throwable);
        }
    }

    public function update(UpdateRequest | array $request): ResponseInterface
    {
        try {
            if ($request instanceof UpdateRequest === false) {
                $request = UpdateRequest::from($request, $this->valinorCache);
            }

            return new UpdateHandler($this->client)->handle($request);
        } catch (Throwable $throwable) {
            throw $this->exceptionHandler->handle($throwable);
        }
    }

    public function query(QueryRequest | array $request): ResponseInterface
    {
        try {
            if ($request instanceof QueryRequest === false) {
                $request = QueryRequest::from($request, $this->valinorCache);
            }

            return new QueryHandler($this->client)->handle($request);
        } catch (Throwable $throwable) {
            throw $this->exceptionHandler->handle($throwable);
        }
    }
}
