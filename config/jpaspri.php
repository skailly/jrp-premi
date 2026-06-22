<?php

return [
    'period_factors' => [
        1 => 0.20,
        2 => 0.30,
        3 => 0.40,
        4 => 0.50,
        6 => 0.60,
        9 => 0.80,
        12 => 1.00,
    ],

    'packages' => [
        'exclusive_plus' => [
            'label' => 'Exclusive Plus',
            'items' => [
                'silver' => [
                    'label' => 'JP-ASPRI SILVER',
                    'premi_per_tahun' => 75000,
                    'jaminan_a' => 25000000,
                    'jaminan_b' => 25000000,
                    'jaminan_c' => 2500000,
                    'rawat_inap' => 500000,
                    'evakuasi' => 2500000,
                ],
                'gold' => [
                    'label' => 'JP-ASPRI GOLD',
                    'premi_per_tahun' => 150000,
                    'jaminan_a' => 50000000,
                    'jaminan_b' => 50000000,
                    'jaminan_c' => 5000000,
                    'rawat_inap' => 1000000,
                    'evakuasi' => 5000000,
                ],
                'platinum' => [
                    'label' => 'JP-ASPRI PLATINUM',
                    'premi_per_tahun' => 300000,
                    'jaminan_a' => 100000000,
                    'jaminan_b' => 100000000,
                    'jaminan_c' => 10000000,
                    'rawat_inap' => 2000000,
                    'evakuasi' => 10000000,
                ],
            ],
        ],

        'executive_plus' => [
            'label' => 'Executive Plus',
            'items' => [
                'superplatinum' => [
                    'label' => 'JP-ASPRI SUPER PLATINUM',
                    'premi_per_tahun' => 725000,
                    'jaminan_a' => 250000000,
                    'jaminan_b' => 250000000,
                    'jaminan_c' => 25000000,
                    'rawat_inap' => 5000000,
                    'evakuasi' => 25000000,
                ],
                'megaplatinum' => [
                    'label' => 'JP-ASPRI MEGA PLATINUM',
                    'premi_per_tahun' => 1450000,
                    'jaminan_a' => 500000000,
                    'jaminan_b' => 500000000,
                    'jaminan_c' => 50000000,
                    'rawat_inap' => 5000000,
                    'evakuasi' => 50000000,
                ],
                'topplatinum' => [
                    'label' => 'JP-ASPRI TOP PLATINUM',
                    'premi_per_tahun' => 2700000,
                    'jaminan_a' => 1000000000,
                    'jaminan_b' => 1000000000,
                    'jaminan_c' => 100000000,
                    'rawat_inap' => 5000000,
                    'evakuasi' => 50000000,
                ],
            ],
        ],
    ],

    'rates' => [
        'general' => [
            'I' => [
                'label' => 'Kelas I - pekerjaan kantor, administrasi, dokter, pengacara, dosen, guru, notaris, dan sejenisnya',
                'jaminan_a' => 0.75,
                'jaminan_b' => 0.75,
                'jaminan_c' => 12.50,
                'rawat_inap' => 10.00,
                'evakuasi' => 3.00,
            ],
            'II' => [
                'label' => 'Kelas II - pekerjaan kantor atau sering dinas luar, tenaga fisik ringan, sales, peneliti, insinyur non-lapangan, dan sejenisnya',
                'jaminan_a' => 0.80,
                'jaminan_b' => 0.80,
                'jaminan_c' => 12.50,
                'rawat_inap' => 10.00,
                'evakuasi' => 3.00,
            ],
            'III' => [
                'label' => 'Kelas III - pekerjaan lapangan/manual, buruh, sopir, montir, masinis, awak kapal, pegawai gudang, dan sejenisnya',
                'jaminan_a' => 0.85,
                'jaminan_b' => 0.90,
                'jaminan_c' => 12.50,
                'rawat_inap' => 10.00,
                'evakuasi' => 3.00,
            ],
            'IV' => [
                'label' => 'Kelas IV - pekerjaan kasar/berbahaya, logger, tambang, penyelam, pilot, bahan peledak, dan sejenisnya',
                'jaminan_a' => 2.90,
                'jaminan_b' => 2.50,
                'jaminan_c' => 15.00,
                'rawat_inap' => 10.00,
                'evakuasi' => 3.00,
            ],
        ],
    ],

    'limits' => [
        'jaminan_a' => 1000000000,
        'jaminan_b' => 1000000000,
        'jaminan_c' => 100000000,
        'rawat_inap' => 5000000,
        'evakuasi' => 50000000,
        'evakuasi_ratio_of_a' => 0.20,
    ],
];