<?php

declare(strict_types=1);

namespace N1ebieski\KSEFClient\Testing\Fixtures\DTOs\Requests\Sessions;

final class FakturaKorygujacaWplaconaZaliczkeFixture extends AbstractFakturaFixture
{
    /**
     * @var array<string, mixed>
     */
    public array $data = [
        'naglowek' => [
            'wariantFormularza' => 'FA (3)',
            'dataWytworzeniaFa' => '2026-02-15T09:30:47Z',
            'systemInfo' => 'Samplofaktur',
        ],
        'podmiot1' => [
            'daneIdentyfikacyjne' => [
                'nip' => '9999999999',
                'nazwa' => 'ABC Developex sp. z o. o.',
            ],
            'adres' => [
                'kodKraju' => 'PL',
                'adresL1' => 'ul. Sadowa 1 m. 3',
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
            'p_1' => '2026-03-17',
            'p_1M' => 'Warszawa',
            'p_2' => 'FK2026/03/7',
            'p_6Group' => [
                'p_6' => '2026-02-15',
            ],
            'p_13_1Group' => [
                'p_13_1' => '133.28',
                'p_14_1' => '30.65',
            ],
            'p_13_2Group' => [
                'p_13_2' => '9107.47',
                'p_14_2' => '728.60',
            ],
            'p_15' => '10000',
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
            'rodzajFaktury' => 'KOR_ZAL',
            'korektaGroup' => [
                'przyczynaKorekty' => 'błędne zafakturowanie zaniżonej kwoty zadatku 20000 powinno być 30000',
                'typKorekty' => '1',
                'daneFaKorygowanej' => [
                    [
                        'dataWystFaKorygowanej' => '2026-02-15',
                        'nrFaKorygowanej' => 'FZ2026/02/150',
                        'nrKSeFGroup' => [
                            'nrKSeF' => '1',
                            'nrKSeFFaKorygowanej' => '9999999999-20230908-8BEF280C8D35-4D',
                        ],
                    ],
                ],
                'p15ZKGroup' => [
                    'p15ZK' => '20000',
                ],
            ],
            'zamowienie' => [
                'wartoscZamowienia' => '375150',
                'zamowienieWiersz' => [
                    [
                        'nrWierszaZam' => 1,
                        'uu_idZ' => 'aaaa111133339990',
                        'p_7Z' => 'mieszkanie 50m^2',
                        'p_8AZ' => 'szt.',
                        'p_8BZ' => '1',
                        'p_9AZ' => '341666.67',
                        'p_11NettoZ' => '341666.67',
                        'p_11VatZ' => '27333.33',
                        'p_12Z' => '8',
                        'stanPrzedZ' => '1',
                    ],
                    [
                        'nrWierszaZam' => 1,
                        'uu_idZ' => 'aaaa111133339990',
                        'p_7Z' => 'mieszkanie 50m^2',
                        'p_8AZ' => 'szt.',
                        'p_8BZ' => '1',
                        'p_9AZ' => '341666.67',
                        'p_11NettoZ' => '341666.67',
                        'p_11VatZ' => '27333.33',
                        'p_12Z' => '8',
                    ],
                    [
                        'nrWierszaZam' => 2,
                        'uu_idZ' => 'aaaa111133339991',
                        'p_7Z' => 'usługi dodatkowe',
                        'p_8AZ' => 'szt.',
                        'p_8BZ' => '1',
                        'p_9AZ' => '5000',
                        'p_11NettoZ' => '5000',
                        'p_11VatZ' => '1150',
                        'p_12Z' => '23',
                        'stanPrzedZ' => '1',
                    ],
                    [
                        'nrWierszaZam' => 2,
                        'uu_idZ' => 'aaaa111133339991',
                        'p_7Z' => 'usługi dodatkowe',
                        'p_8AZ' => 'szt.',
                        'p_8BZ' => '1',
                        'p_9AZ' => '5000',
                        'p_11NettoZ' => '5000',
                        'p_11VatZ' => '1150',
                        'p_12Z' => '23',
                    ],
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
