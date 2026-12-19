<?php

declare(strict_types=1);

namespace N1ebieski\KSEFClient\Testing\Fixtures\DTOs\Requests\Sessions;

final class FakturaKorygujacaMetodaRoznicowaFixture extends AbstractFakturaFixture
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
            'nrKlienta' => 'fdfd778343',
            'jst' => '2',
            'gv' => '2',
        ],
        'fa' => [
            'kodWaluty' => 'PLN',
            'p_1' => '2026-03-15',
            'p_1M' => 'Warszawa',
            'p_2' => 'FK2026/03/200',
            'p_6Group' => [
                'p_6' => '2026-01-27',
            ],
            'p_13_1Group' => [
                'p_13_1' => '-162.60',
                'p_14_1' => '-37.40',
            ],
            'p_15' => '-200',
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
            'rodzajFaktury' => 'KOR',
            'korektaGroup' => [
                'przyczynaKorekty' => 'obniżka ceny o 200 zł z uwagi na uszkodzenia estetyczne',
                'typKorekty' => '3',
                'daneFaKorygowanej' => [
                    [
                        'dataWystFaKorygowanej' => '2026-02-15',
                        'nrFaKorygowanej' => 'FV2026/02/150',
                        'nrKSeFGroup' => [
                            'nrKSeF' => '1',
                            'nrKSeFFaKorygowanej' => '9999999999-20230908-8BEF280C8D35-4D',
                        ],
                    ],
                ],
            ],
            'faWiersz' => [
                [
                    'nrWierszaFa' => 1,
                    'uu_id' => 'aaaa111133339990',
                    'p_7' => 'lodówka Zimnotech mk1',
                    'p_8A' => 'szt.',
                    'p_8B' => '1',
                    'p_9A' => '-162.60',
                    'p_11' => '-162.60',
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
