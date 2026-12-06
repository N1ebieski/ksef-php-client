<?php

declare(strict_types=1);

namespace N1ebieski\KSEFClient\Contracts\Resources\Testdata\Tokens;

use N1ebieski\KSEFClient\Contracts\HttpClient\ResponseInterface;
use N1ebieski\KSEFClient\Requests\Testdata\Tokens\ExpireApproval\ExpireApprovalRequest;

interface TokensResourceInterface
{
    /**
     * @param ExpireApprovalRequest|array<string, mixed> $request
     */
    public function expireApproval(ExpireApprovalRequest | array $request): ResponseInterface;
}
