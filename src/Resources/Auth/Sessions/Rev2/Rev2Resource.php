<?php

declare(strict_types=1);

namespace N1ebieski\KSEFClient\Resources\Auth\Sessions\Rev2;

use CuyZ\Valinor\Cache\Cache;
use N1ebieski\KSEFClient\Contracts\Exception\ExceptionHandlerInterface;
use N1ebieski\KSEFClient\Contracts\HttpClient\HttpClientInterface;
use N1ebieski\KSEFClient\Contracts\HttpClient\ResponseInterface;
use N1ebieski\KSEFClient\Contracts\Resources\Auth\Sessions\Rev2\Rev2ResourceInterface;
use N1ebieski\KSEFClient\Requests\Auth\Sessions\Rev2\List\ListHandler;
use N1ebieski\KSEFClient\Requests\Auth\Sessions\Rev2\List\ListRequest;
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

    public function list(ListRequest | array $request = []): ResponseInterface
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
}
