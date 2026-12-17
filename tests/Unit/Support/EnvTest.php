<?php

declare(strict_types=1);

namespace N1ebieski\KSEFClient\Tests\Unit\Support;

use N1ebieski\KSEFClient\Support\Env;
use RuntimeException;

test('returns an environment variable as a string', function (): void {
    putenv('KSEF_TEST_ENV=value');

    try {
        expect(Env::has('KSEF_TEST_ENV'))->toBeTrue();
        expect(Env::string('KSEF_TEST_ENV'))->toBe('value');
    } finally {
        putenv('KSEF_TEST_ENV');
    }
});

test('throws when an environment variable is missing', function (): void {
    putenv('KSEF_MISSING_ENV');

    expect(Env::has('KSEF_MISSING_ENV'))->toBeFalse();
    expect(fn (): string => Env::string('KSEF_MISSING_ENV'))
        ->toThrow(RuntimeException::class, 'Environment variable [KSEF_MISSING_ENV] is not defined.');
});
