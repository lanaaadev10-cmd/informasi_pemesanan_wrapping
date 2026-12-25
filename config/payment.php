<?php

return [
    'active_bank' => 'BNI',

    'disclaimer' => 'Rekening sementara untuk keperluan verifikasi/audit (belum rekening resmi mitra).',

    'banks' => [
        'BNI' => [
            'code' => 'BNI',
            'option_value' => 'Transfer BNI',
            'name' => 'Bank Negara Indonesia (BNI)',
            'account_number_display' => '1889913386',
            'account_number_copy' => '1889913386',
            'account_holder' => 'Ahmad Septa Argya Putra',
            'is_active' => true,
            'status_label' => 'Aktif',
        ],
        'BCA' => [
            'code' => 'BCA',
            'option_value' => 'Transfer BCA',
            'name' => 'Bank Central Asia (BCA)',
            'account_number_display' => '-',
            'account_number_copy' => '',
            'account_holder' => '-',
            'is_active' => false,
            'status_label' => 'Belum tersedia',
        ],
        'BRI' => [
            'code' => 'BRI',
            'option_value' => 'Transfer BRI',
            'name' => 'Bank Rakyat Indonesia (BRI)',
            'account_number_display' => '-',
            'account_number_copy' => '',
            'account_holder' => '-',
            'is_active' => false,
            'status_label' => 'Belum tersedia',
        ],
        'BSI' => [
            'code' => 'BSI',
            'option_value' => 'Transfer BSI',
            'name' => 'Bank Syariah Indonesia (BSI)',
            'account_number_display' => '-',
            'account_number_copy' => '',
            'account_holder' => '-',
            'is_active' => false,
            'status_label' => 'Belum tersedia',
        ],
        'MANDIRI' => [
            'code' => 'MANDIRI',
            'option_value' => 'Transfer Mandiri',
            'name' => 'Bank Mandiri',
            'account_number_display' => '-',
            'account_number_copy' => '',
            'account_holder' => '-',
            'is_active' => false,
            'status_label' => 'Belum tersedia',
        ],
    ],
];
