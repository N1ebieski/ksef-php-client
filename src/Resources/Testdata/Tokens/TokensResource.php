<?php

declare(strict_types=1);

namespace N1ebieski\KSEFClient\Resources\Testdata\Tokens;

use CuyZ\Valinor\Cache\Cache;
use N1ebieski\KSEFClient\Contracts\Exception\ExceptionHandlerInterface;
use N1ebieski\KSEFClient\Contracts\HttpClient\HttpClientInterface;
use N1ebieski\KSEFClient\Contracts\HttpClient\ResponseInterface;
use N1ebieski\KSEFClient\Contracts\Resources\Testdata\Tokens\TokensResourceInterface;
use N1ebieski\KSEFClient\Requests\Testdata\Tokens\ExpireApproval\ExpireApprovalHandler;
use N1ebieski\KSEFClient\Requests\Testdata\Tokens\ExpireApproval\ExpireApprovalRequest;
use N1ebieski\KSEFClient\Resources\AbstractResource;
use Throwable;

final class TokensResource extends AbstractResource implements TokensResourceInterface
{
    public function __construct(
        private readonly HttpClientInterface $client,
        private readonly ExceptionHandlerInterface $exceptionHandler,
        private readonly ?Cache $valinorCache = null
    ) {
    }

    public function expireApproval(ExpireApprovalRequest | array $request): ResponseInterface
    {
        try {
            if ($request instanceof ExpireApprovalRequest === false) {
                $request = ExpireApprovalRequest::from($request, $this->valinorCache);
            }

            return (new ExpireApprovalHandler($this->client))->handle($request);
        } catch (Throwable $throwable) {
            throw $this->exceptionHandler->handle($throwable);
        }
    }
}
