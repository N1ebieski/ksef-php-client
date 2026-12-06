<?php

declare(strict_types=1);

namespace N1ebieski\KSEFClient\Resources\Tokens\Rev2;

use CuyZ\Valinor\Cache\Cache;
use N1ebieski\KSEFClient\Contracts\Exception\ExceptionHandlerInterface;
use N1ebieski\KSEFClient\Contracts\HttpClient\HttpClientInterface;
use N1ebieski\KSEFClient\Contracts\HttpClient\ResponseInterface;
use N1ebieski\KSEFClient\Contracts\Resources\Tokens\Rev2\Rev2ResourceInterface;
use N1ebieski\KSEFClient\Requests\Tokens\Rev2\Create\CreateHandler;
use N1ebieski\KSEFClient\Requests\Tokens\Rev2\Create\CreateRequest;
use N1ebieski\KSEFClient\Requests\Tokens\Rev2\List\ListHandler;
use N1ebieski\KSEFClient\Requests\Tokens\Rev2\List\ListRequest;
use N1ebieski\KSEFClient\Requests\Tokens\Rev2\Status\StatusHandler;
use N1ebieski\KSEFClient\Requests\Tokens\Rev2\Status\StatusRequest;
use N1ebieski\KSEFClient\Resources\AbstractResource;
use Throwable;

final class Rev2Resource extends AbstractResource implements Rev2ResourceInterface
{
    public function __construct(
        private readonly HttpClientInterface $client,
        private readonly ExceptionHandlerInterface $exceptionHandler,
        private readonly ?Cache $valinorCache = null,
    ) {
    }

    public function create(CreateRequest | array $request): ResponseInterface
    {
        try {
            if ($request instanceof CreateRequest === false) {
                $request = CreateRequest::from($request, $this->valinorCache);
            }

            return (new CreateHandler($this->client))->handle($request);
        } catch (Throwable $throwable) {
            throw $this->exceptionHandler->handle($throwable);
        }
    }

    public function list(ListRequest | array $request): ResponseInterface
    {
        try {
            if ($request instanceof ListRequest === false) {
                $request = ListRequest::from($request, $this->valinorCache);
            }

            return (new ListHandler($this->client))->handle($request);
        } catch (Throwable $throwable) {
            throw $this->exceptionHandler->handle($throwable);
        }
    }

    public function status(StatusRequest | array $request): ResponseInterface
    {
        try {
            if ($request instanceof StatusRequest === false) {
                $request = StatusRequest::from($request, $this->valinorCache);
            }

            return (new StatusHandler($this->client))->handle($request);
        } catch (Throwable $throwable) {
            throw $this->exceptionHandler->handle($throwable);
        }
    }
}
