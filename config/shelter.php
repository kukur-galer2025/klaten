<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Kontak & Rekening Pembayaran Manual
    |--------------------------------------------------------------------------
    |
    | Sistem tidak memakai payment gateway. Pembayaran dilakukan lewat transfer
    | manual lalu bukti transfer diverifikasi oleh pengurus. Isi data rekening
    | lewat .env agar tidak tertanam di kode.
    |
    */

    'contact' => [
        'email' => env('SHELTER_EMAIL', 'info@klaten89.com'),
        'phone' => env('SHELTER_PHONE'),
        'whatsapp' => env('SHELTER_WHATSAPP'),
        'address' => env('SHELTER_ADDRESS', 'Jakarta, Indonesia'),
        'office_hours' => env('SHELTER_OFFICE_HOURS', 'Senin – Sabtu, 08.00 – 20.00 WIB'),
    ],

    'bank' => [
        'name' => env('SHELTER_BANK_NAME'),
        'account_number' => env('SHELTER_BANK_ACCOUNT_NUMBER'),
        'account_holder' => env('SHELTER_BANK_ACCOUNT_HOLDER'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Paket Virtual Office (biaya per bulan)
    |--------------------------------------------------------------------------
    */

    'virtual_office' => [
        'durations' => [1, 3, 6, 12],
        'plans' => [
            'basic' => [
                'label' => 'Basic',
                'monthly_fee' => 150000,
                'tagline' => 'Untuk usaha rintisan yang butuh alamat resmi.',
                'services' => [
                    'Alamat usaha di Jakarta',
                    'Penerimaan surat & paket',
                    'Notifikasi surat via email',
                ],
            ],
            'standard' => [
                'label' => 'Standard',
                'monthly_fee' => 300000,
                'tagline' => 'Untuk UMKM yang mulai rutin bertemu klien.',
                'services' => [
                    'Semua layanan Basic',
                    'Dukungan administrasi dokumen',
                    'Ruang rapat 4 jam/bulan',
                    'Akses jejaring komunitas',
                ],
            ],
            'premium' => [
                'label' => 'Premium',
                'monthly_fee' => 500000,
                'tagline' => 'Untuk bisnis yang butuh layanan lengkap.',
                'services' => [
                    'Semua layanan Standard',
                    'Ruang rapat 10 jam/bulan',
                    'Hot desk 8 hari/bulan',
                    'Prioritas mentoring bisnis',
                ],
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Coworking Space
    |--------------------------------------------------------------------------
    |
    | per_person = true  → harga dikalikan jumlah orang dan jam.
    | units              → kapasitas kursi (per_person) atau jumlah ruang.
    |
    */

    'coworking' => [
        'opening_time' => '08:00',
        'closing_time' => '21:00',
        'spaces' => [
            'hot_desk' => [
                'label' => 'Hot Desk',
                'price_per_hour' => 10000,
                'per_person' => true,
                'units' => 20,
                'max_people' => 5,
                'description' => 'Meja fleksibel di area bersama, cocok untuk kerja harian.',
            ],
            'dedicated_desk' => [
                'label' => 'Dedicated Desk',
                'price_per_hour' => 15000,
                'per_person' => true,
                'units' => 8,
                'max_people' => 3,
                'description' => 'Meja tetap yang lebih tenang dengan loker pribadi.',
            ],
            'meeting_room' => [
                'label' => 'Ruang Rapat',
                'price_per_hour' => 75000,
                'per_person' => false,
                'units' => 1,
                'max_people' => 10,
                'description' => 'Ruang rapat hingga 10 orang lengkap dengan layar presentasi.',
            ],
            'private_office' => [
                'label' => 'Private Office',
                'price_per_hour' => 100000,
                'per_person' => false,
                'units' => 2,
                'max_people' => 6,
                'description' => 'Ruang tertutup untuk tim kecil yang butuh privasi.',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Target Aspirasional 5 Tahun (Proposal slide 12)
    |--------------------------------------------------------------------------
    */

    'targets' => [
        'shelter_beneficiaries' => 2000,
        'virtual_office_businesses' => 100,
        'coworking_members' => 200,
        'bootcamp_participants' => 500,
    ],

];
