<?php

declare(strict_types=1);

namespace N1ebieski\KSEFClient\Testing\Fixtures\DTOs\Requests\Sessions;

final class FakturaExportFixture extends AbstractFakturaFixture
{
    /**
     * @var array<string, mixed>
     */
    public array $data = [
        'naglowek' => [
            'wariantFormularza' => 'FA (3)',
            'dataWytworzeniaFa' => '2026-02-01T00:00:00Z',
            'systemInfo' => 'SamploFaktur',
        ],
        'podmiot1' => [
            'daneIdentyfikacyjne' => [
                'nip' => '9999999999',
                'nazwa' => 'ABC AGD sp. z o. o.',
            ],
            'adres' => [
                'kodKraju' => 'PL',
                'adresL1' => 'ul. Kwiatowa 1 m. 2',
                'adresL2' => '00-001 Warszawa',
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
                    'kodKraju' => 'US',
                    'nrID' => '999999999',
                ],
                'nazwa' => 'EFG Ltd.',
            ],
            'adres' => [
                'kodKraju' => 'US',
                'adresL1' => 'Flower (St) 1',
                'adresL2' => 'Seattle, WA 99999',
            ],
            'daneKontaktowe' => [
                [
                    'email' => 'john@smith.us',
                    'telefon' => '555777999',
                ],
            ],
            'jst' => '2',
            'gv' => '2',
        ],
        'fa' => [
            'kodWaluty' => 'USD',
            'p_1' => '2026-06-15',
            'p_1M' => 'Warszawa',
            'p_2' => 'FV2026/02/150',
            'p_13_6_3' => '8000',
            'p_15' => '8000',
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
            'rodzajFaktury' => 'VAT',
            'faWiersz' => [
                [
                    'nrWierszaFa' => 1,
                    'uu_id' => 'aaaa111133339990',
                    'p_6A' => '2026-01-03',
                    'p_7' => 'lodówka Zimnotech mk1',
                    'p_8A' => 'szt.',
                    'p_8B' => '20',
                    'p_9A' => '400',
                    'p_11' => '8000',
                    'p_12' => '0 EX',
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
