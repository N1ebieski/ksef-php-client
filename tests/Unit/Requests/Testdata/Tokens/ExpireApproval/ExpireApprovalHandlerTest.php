<?php

declare(strict_types=1);

use N1ebieski\KSEFClient\Requests\Testdata\Tokens\ExpireApproval\ExpireApprovalRequest;
use N1ebieski\KSEFClient\Testing\Fixtures\Requests\Error\ErrorResponseFixture;
use N1ebieski\KSEFClient\Testing\Fixtures\Requests\Testdata\Tokens\ExpireApproval\ExpireApprovalRequestFixture;
use N1ebieski\KSEFClient\Testing\Fixtures\Requests\Testdata\Tokens\ExpireApproval\ExpireApprovalResponseFixture;
use N1ebieski\KSEFClient\Tests\Unit\AbstractTestCase;

/** @var AbstractTestCase $this */

/**
 * @return array<string, array{ExpireApprovalRequestFixture, ExpireApprovalResponseFixture}>
 */
dataset('validResponseProvider', function (): array {
    $requests = [
        new ExpireApprovalRequestFixture(),
    ];

    $responses = [
        new ExpireApprovalResponseFixture(),
    ];

    $combinations = [];

    foreach ($requests as $request) {
        foreach ($responses as $response) {
            $combinations["{$request->name}, {$response->name}"] = [$request, $response];
        }
    }

    /** @var array<string, array{ExpireApprovalRequestFixture, ExpireApprovalResponseFixture}> */
    return $combinations;
});

test('valid response', function (ExpireApprovalRequestFixture $requestFixture, ExpireApprovalResponseFixture $responseFixture): void {
    /** @var AbstractTestCase $this */
    $clientStub = $this->createClientStubWithFixture($responseFixture);

    $request = ExpireApprovalRequest::from($requestFixture->data);

    expect($request)->toBeFixture($requestFixture->data);

    $response = $clientStub->testdata()->tokens()->expireApproval($requestFixture->data);

    expect($response->status())->toEqual($responseFixture->statusCode);
})->with('validResponseProvider');

test('invalid response', function (): void {
    $responseFixture = new ErrorResponseFixture();

    expect(function () use ($responseFixture): void {
        /** @var AbstractTestCase $this */
        $requestFixture = new ExpireApprovalRequestFixture();

        $clientStub = $this->createClientStubWithFixture($responseFixture);

        $clientStub->testdata()->tokens()->expireApproval($requestFixture->data);
    })->toBeExceptionFixture($responseFixture->data);
});
