<?php

declare(strict_types=1);

namespace N1ebieski\KSEFClient\Testing\Fixtures\DTOs\Requests\Sessions;

final class FakturaKorygujacaRozliczajacaFixture extends AbstractFakturaFixture
{
    /**
     * @var array<string, mixed>
     */
    public array $data = [
        'naglowek' => [
            'wariantFormularza' => 'FA (3)',
            'dataWytworzeniaFa' => '2026-08-17T00:00:00Z',
            'systemInfo' => 'Samplofaktur',
        ],
        'podmiot1' => [
            'daneIdentyfikacyjne' => [
                'nip' => '9999999999',
                'nazwa' => 'ABC Developex S.A.',
            ],
            'adres' => [
                'kodKraju' => 'PL',
                'adresL1' => 'ul. Sadowa 1 lok. 3',
                'adresL2' => '00-002 Kraków',
            ],
            'daneKontaktowe' => [
                [
                    'email' => 'abc@abc.pl',
                    'telefon' => '667444555',
                ],
            ],
        ],
        'podmiot2' => [
            'daneIdentyfikacyjne' => [
                'idGroup' => [
                    'nip' => '1111111111',
                ],
                'nazwa' => 'F.H.U. Jan Kowalski',
            ],
            'adres' => [
                'kodKraju' => 'PL',
                'adresL1' => 'ul. Polna 1',
                'adresL2' => '00-001 Warszawa',
            ],
            'daneKontaktowe' => [
                [
                    'email' => 'jan@kowalski.pl',
                    'telefon' => '555777999',
                ],
            ],
            'jst' => '2',
            'gv' => '2',
        ],
        'podmiot3' => [
            [
                'daneIdentyfikacyjne' => [
                    'idGroup' => [
                        'nip' => '3333333333',
                    ],
                    'nazwa' => 'F.H.U. Grażyna Kowalska',
                ],
                'adres' => [
                    'kodKraju' => 'PL',
                    'adresL1' => 'ul. Polna 1',
                    'adresL2' => '00-001 Warszawa',
                ],
                'daneKontaktowe' => [
                    [
                        'email' => 'jan@kowalski.pl',
                        'telefon' => '555777999',
                    ],
                ],
                'rolaGroup' => [
                    'rola' => '4',
                ],
                'udzial' => '50',
            ],
        ],
        'fa' => [
            'kodWaluty' => 'PLN',
            'p_1' => '2026-08-17',
            'p_1M' => 'Warszawa',
            'p_2' => 'FK2026/09/1',
            'p_6Group' => [
                'p_6' => '2026-09-17',
            ],
            'p_13_1Group' => [
                'p_13_1' => '101.76',
                'p_14_1' => '23.41',
            ],
            'p_13_2Group' => [
                'p_13_2' => '6953.54',
                'p_14_2' => '556.29',
            ],
            'p_15' => '7635',
            'adnotacje' => [
                'p_16' => '2',
                'p_17' => '2',
                'p_18' => '2',
                'p_18A' => '2',
                'zwolnienie' => [
                    'p_19Group' => [
                        'p_19N' => '1',
                    ],
                ],
                'noweSrodkiTransportu' => [
                    'p_22Group' => [
                        'p_22N' => '1',
                    ],
                ],
                'p_23' => '2',
                'pMarzy' => [
                    'p_PMarzyGroup' => [
                        'p_PMarzyN' => '1',
                    ],
                ],
            ],
            'rodzajFaktury' => 'KOR_ROZ',
            'korektaGroup' => [
                'przyczynaKorekty' => 'błędne zafakturowanie kwoty pozostałej do zapłaty: było 300000, a powinno być 307635',
                'typKorekty' => '1',
                'daneFaKorygowanej' => [
                    [
                        'dataWystFaKorygowanej' => '2026-08-17',
                        'nrFaKorygowanej' => 'FV2026/08/12',
                        'nrKSeFGroup' => [
                            'nrKSeF' => '1',
                            'nrKSeFFaKorygowanej' => '9999999999-20230908-8BEF280C8D35-4D',
                        ],
                    ],
                ],
                'p15ZKGroup' => [
                    'p15ZK' => '300000',
                ],
            ],
            'fakturaZaliczkowa' => [
                [
                    'nrKSeFZNGroup' => [
                        'nrKSeFFaZaliczkowej' => '9999999999-20230908-76B2B580D4DC-80',
                    ],
                ],
            ],
            'faWiersz' => [
                [
                    'nrWierszaFa' => 1,
                    'uu_id' => 'aaaa111133339997',
                    'p_7' => 'mieszkanie 50m^2',
                    'p_8A' => 'szt.',
                    'p_8B' => '1',
                    'p_9A' => '307500',
                    'p_11' => '307500',
                    'p_12' => '8',
                    'gtu' => 'GTU_10',
                    'stanPrzed' => '1',
                ],
                [
                    'nrWierszaFa' => 1,
                    'uu_id' => 'aaaa111133339997',
                    'p_7' => 'mieszkanie 50m2',
                    'p_8A' => 'szt.',
                    'p_8B' => '1',
                    'p_9A' => '307500',
                    'p_11' => '307500',
                    'p_12' => '8',
                    'gtu' => 'GTU_10',
                ],
                [
                    'nrWierszaFa' => 2,
                    'uu_id' => 'aaaa111133339998',
                    'p_7' => 'usługi dodatkowe',
                    'p_8A' => 'szt.',
                    'p_8B' => '1',
                    'p_9A' => '4500',
                    'p_11' => '4500',
                    'p_12' => '23',
                    'stanPrzed' => '1',
                ],
                [
                    'nrWierszaFa' => 2,
                    'uu_id' => 'aaaa111133339998',
                    'p_7' => 'usługi dodatkowe',
                    'p_8A' => 'szt.',
                    'p_8B' => '1',
                    'p_9A' => '4500',
                    'p_11' => '4500',
                    'p_12' => '23',
                ],
            ],
        ],
        'stopka' => [
            'informacje' => [
                [
                    'stopkaFaktury' => 'Kapiał zakładowy 5 000 000',
                ],
            ],
            'rejestry' => [
                [
                    'krs' => '0000099999',
                    'regon' => '999999999',
                    'bdo' => '000099999',
                ],
            ],
        ],
    ];
}
