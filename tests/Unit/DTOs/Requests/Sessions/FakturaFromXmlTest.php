<?php

declare(strict_types=1);

namespace N1ebieski\KSEFClient\Tests\Unit\DTOs\Requests\Sessions;

use CuyZ\Valinor\Cache\Cache;
use N1ebieski\KSEFClient\Actions\NormalizeXml\AddNamespaceToXml\AddNamespaceToXmlAction;
use N1ebieski\KSEFClient\Actions\NormalizeXml\AddNamespaceToXml\AddNamespaceToXmlHandler;
use N1ebieski\KSEFClient\DTOs\Requests\Sessions\Faktura;
use N1ebieski\KSEFClient\Factories\ValinorCacheFactory;
use N1ebieski\KSEFClient\Testing\Fixtures\DTOs\Requests\Sessions\AbstractFakturaFixture;
use N1ebieski\KSEFClient\Testing\Fixtures\DTOs\Requests\Sessions\FakturaExportFixture;
use N1ebieski\KSEFClient\Testing\Fixtures\DTOs\Requests\Sessions\FakturaKorygujacaDaneNabywcyFixture;
use N1ebieski\KSEFClient\Testing\Fixtures\DTOs\Requests\Sessions\FakturaKorygujacaMetodaRoznicowaFixture;
use N1ebieski\KSEFClient\Testing\Fixtures\DTOs\Requests\Sessions\FakturaKorygujacaPozaKsefFixture;
use N1ebieski\KSEFClient\Testing\Fixtures\DTOs\Requests\Sessions\FakturaKorygujacaRozliczajacaFixture;
use N1ebieski\KSEFClient\Testing\Fixtures\DTOs\Requests\Sessions\FakturaKorygujacaUniwersalnaFixture;
use N1ebieski\KSEFClient\Testing\Fixtures\DTOs\Requests\Sessions\FakturaKorygujacaWplaconaZaliczkeFixture;
use N1ebieski\KSEFClient\Testing\Fixtures\DTOs\Requests\Sessions\FakturaRozliczajacaZaliczkeFixture;
use N1ebieski\KSEFClient\Testing\Fixtures\DTOs\Requests\Sessions\FakturaSprzedazyTowaruFixture;
use N1ebieski\KSEFClient\Testing\Fixtures\DTOs\Requests\Sessions\FakturaSprzedazyTowaruFpTpFixture;
use N1ebieski\KSEFClient\Testing\Fixtures\DTOs\Requests\Sessions\FakturaSprzedazyTowaruWithFloatsFixture;
use N1ebieski\KSEFClient\Testing\Fixtures\DTOs\Requests\Sessions\FakturaSprzedazyUslugLeasinguOperacyjnegoFixture;
use N1ebieski\KSEFClient\Testing\Fixtures\DTOs\Requests\Sessions\FakturaUproszczonaFixture;
use N1ebieski\KSEFClient\Testing\Fixtures\DTOs\Requests\Sessions\FakturaVatMarzaFixture;
use N1ebieski\KSEFClient\Testing\Fixtures\DTOs\Requests\Sessions\FakturaWWalucieObcejFixture;
use N1ebieski\KSEFClient\Testing\Fixtures\DTOs\Requests\Sessions\FakturaZaliczkaCzesciowaFixture;
use N1ebieski\KSEFClient\Testing\Fixtures\DTOs\Requests\Sessions\FakturaZaliczkowaZDodatkowymNabywcaFixture;
use N1ebieski\KSEFClient\Testing\Fixtures\DTOs\Requests\Sessions\FakturaZVatUEFixture;
use N1ebieski\KSEFClient\Testing\Fixtures\DTOs\Requests\Sessions\FakturaZwolnienieVatFixture;
use N1ebieski\KSEFClient\Testing\Fixtures\DTOs\Requests\Sessions\FakturaZZalacznikiemFixture;
use N1ebieski\KSEFClient\Testing\Fixtures\DTOs\Requests\Sessions\FakturaZZaplataCzesciowaFixture;

dataset('faktura fixtures', function (): array {
    $fixtures = [
        'sprzedaz towaru'                 => new FakturaSprzedazyTowaruFixture(),
        'sprzedaz towaru z float'         => new FakturaSprzedazyTowaruWithFloatsFixture(),
        'sprzedaz towaru FP/TP'           => new FakturaSprzedazyTowaruFpTpFixture(),
        'sprzedaz uslug leasing'          => new FakturaSprzedazyUslugLeasinguOperacyjnegoFixture(),
        'faktura uproszczona'             => new FakturaUproszczonaFixture(),
        'faktura w walucie obcej'         => new FakturaWWalucieObcejFixture(),
        'faktura eksportowa'              => new FakturaExportFixture(),
        'VAT UE'                          => new FakturaZVatUEFixture(),
        'zwolnienie VAT'                  => new FakturaZwolnienieVatFixture(),
        'VAT marza'                       => new FakturaVatMarzaFixture(),
        'zaliczkowa z dodatkowym nabywca' => new FakturaZaliczkowaZDodatkowymNabywcaFixture(),
        'zaliczkowa czesc'                => new FakturaZaliczkaCzesciowaFixture(),
        'zaplata czesciowa'               => new FakturaZZaplataCzesciowaFixture(),
        'korygujaca poza KSeF'            => new FakturaKorygujacaPozaKsefFixture(),
        'korygujaca dane nabywcy'         => new FakturaKorygujacaDaneNabywcyFixture(),
        'korygujaca metoda roznicowa'     => new FakturaKorygujacaMetodaRoznicowaFixture(),
        'korygujaca rozliczajaca zaliczke' => new FakturaKorygujacaRozliczajacaFixture(),
        'korygujaca wplacona zaliczke'    => new FakturaKorygujacaWplaconaZaliczkeFixture(),
        'rozliczajaca zaliczke'           => new FakturaRozliczajacaZaliczkeFixture(),
        'korygujaca uniwersalna'          => new FakturaKorygujacaUniwersalnaFixture(),
        'z zalacznikiem'                  => new FakturaZZalacznikiemFixture(),
    ];

    $valinorCache = [
        'without cache' => null,
        'with cache' => ValinorCacheFactory::make(watcher: true)
    ];

    $combinations = [];

    foreach ($fixtures as $key => $fixture) {
        foreach ($valinorCache as $valinorCacheKey => $valinorCacheValue) {
            $combinations["{$key}, {$valinorCacheKey}"] = [$fixture, $valinorCacheValue];
        }
    }

    return $combinations;
});

test('fromXml round-trip produces identical XML', function (AbstractFakturaFixture $fixture, ?Cache $valinorCache): void {
    $original = Faktura::from($fixture->data, $valinorCache);

    $deserialized = Faktura::fromXml($original->toXml(), $valinorCache);

    expect($deserialized->toXml())->toBe($original->toXml());
})->with('faktura fixtures');

test('fromXml round-trip produces identical XML when using prefix namespaces', function (AbstractFakturaFixture $fixture, ?Cache $valinorCache): void {
    $original = Faktura::from($fixture->data, $valinorCache);

    $addNamespaceToXmlHandler = new AddNamespaceToXmlHandler();

    $xmlWithNamespace = $addNamespaceToXmlHandler->handle(
        new AddNamespaceToXmlAction(
            xml: $original->toXml(),
            prefix: 'ns0',
            namespaceUri: 'http://crd.gov.pl/wzor/2025/06/25/13775/'
        )
    );

    $deserialized = Faktura::fromXml($xmlWithNamespace, $valinorCache);

    expect($deserialized->toXml())->toBe($original->toXml());
})->with('faktura fixtures');
