<?php

declare(strict_types=1);

namespace N1ebieski\KSEFClient\Tests\Unit\Actions\GeneratePDF;

use DateTimeImmutable;
use N1ebieski\KSEFClient\Actions\GeneratePDF\GeneratePDFAction;
use N1ebieski\KSEFClient\Actions\GeneratePDF\GeneratePDFHandler;
use N1ebieski\KSEFClient\DTOs\QRCodes;
use N1ebieski\KSEFClient\ValueObjects\KsefFeInvoiceConverterPath;
use N1ebieski\KSEFClient\ValueObjects\QRCode;
use N1ebieski\KSEFClient\ValueObjects\Requests\KsefNumber;
use RuntimeException;

/** @var array<string, string> $files */
$files = [];

beforeEach(function () use (&$files): void {
    $tempDir = sys_get_temp_dir();
    $id = bin2hex(random_bytes(8));

    $files = [
        // The extension must be .js or .exe for KsefFeInvoiceConverterPath; the stub is a shell script run by /bin/sh
        'converter' => "{$tempDir}/ksef_converter_stub_{$id}.js",
        'arguments' => "{$tempDir}/ksef_converter_arguments_{$id}.txt",
        'marker' => "{$tempDir}/ksef_converter_marker_{$id}",
    ];

    // Stub converter: writes one argument per line and a fake PDF to the output path ($3)
    $stub = "#!/bin/sh\n"
        . "for argument in \"\$@\"; do printf '%s\\n' \"\$argument\"; done > '{$files['arguments']}'\n"
        . "printf 'PDF' > \"\$3\"\n";

    if (file_put_contents($files['converter'], $stub) === false) {
        throw new RuntimeException("Unable to write converter stub in {$tempDir}.");
    }
});

afterEach(function () use (&$files): void {
    foreach ($files as $file) {
        if (file_exists($file)) {
            unlink($file);
        }
    }
});

/**
 * @return list<string>
 */
function readConverterArguments(string $file): array
{
    $content = file_get_contents($file);

    if ($content === false) {
        throw new RuntimeException("Unable to read converter arguments from {$file}.");
    }

    return explode("\n", rtrim($content, "\n"));
}

test('watermark is passed to the converter as one argument and is not run by a shell', function (string $watermark) use (&$files): void {
    $watermark = str_replace('{marker}', $files['marker'], $watermark);

    $pdfs = (new GeneratePDFHandler())->handle(new GeneratePDFAction(
        ksefFeInvoiceConverterPath: KsefFeInvoiceConverterPath::from($files['converter']),
        nodePath: '/bin/sh',
        invoiceDocument: '<Faktura/>',
        watermark: $watermark,
    ));

    $arguments = readConverterArguments($files['arguments']);

    expect($pdfs->invoice)->toBe('PDF');
    expect(array_slice($arguments, 3))->toBe(['--watermark', $watermark]);
    expect(file_exists($files['marker']))->toBeFalse();
})->with([
    'command substitution' => ['KOPIA $(touch {marker})'],
    'backticks' => ['KOPIA `touch {marker}`'],
    'double quote' => ['KOPIA" --watermark "INNY'],
    'semicolon' => ['KOPIA"; touch {marker}; echo "'],
    'plain text' => ['KOPIA'],
    'spaces and unicode' => ['Kopia dla Bożydara Kowalskiego'],
])->skipOnWindows();

test('converter receives all invoice options in the same order as before', function () use (&$files): void {
    $qrCodes = new QRCodes(
        QRCode::from('raw1', 'https://qr-test.ksef.mf.gov.pl/invoice/6669666924/24-11-2025/aGFzaA'),
        QRCode::from('raw2', 'https://qr-test.ksef.mf.gov.pl/certificate/Nip/6669666924/6669666924/01AB/aGFzaA/c2ln'),
    );

    (new GeneratePDFHandler())->handle(new GeneratePDFAction(
        ksefFeInvoiceConverterPath: KsefFeInvoiceConverterPath::from($files['converter']),
        nodePath: '/bin/sh',
        invoiceDocument: '<Faktura/>',
        ksefNumber: KsefNumber::from('6669666924-20251124-012345-6789AB-CD'),
        acquisitionDate: new DateTimeImmutable('2025-11-24'),
        qrCodes: $qrCodes,
        watermark: 'KOPIA',
    ));

    $arguments = readConverterArguments($files['arguments']);

    expect($arguments[0])->toBe('invoice');
    expect(array_slice($arguments, 3))->toBe([
        '--qr-code', 'https://qr-test.ksef.mf.gov.pl/invoice/6669666924/24-11-2025/aGFzaA',
        '--qr-code2', 'https://qr-test.ksef.mf.gov.pl/certificate/Nip/6669666924/6669666924/01AB/aGFzaA/c2ln',
        '--watermark', 'KOPIA',
        '--nr-ksef', '6669666924-20251124-012345-6789AB-CD',
        '--ac-date', '24.11.2025',
    ]);
})->skipOnWindows();

test('upo gets no invoice options', function () use (&$files): void {
    $pdfs = (new GeneratePDFHandler())->handle(new GeneratePDFAction(
        ksefFeInvoiceConverterPath: KsefFeInvoiceConverterPath::from($files['converter']),
        nodePath: '/bin/sh',
        upoDocument: '<UPO/>',
        watermark: 'KOPIA',
    ));

    $arguments = readConverterArguments($files['arguments']);

    expect($pdfs->upo)->toBe('PDF');
    expect($arguments[0])->toBe('upo');
    expect($arguments)->toHaveCount(3);
})->skipOnWindows();
