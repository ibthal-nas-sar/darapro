<?php

return [
    'font_dir' => public_path('fonts'),
    'font_cache' => storage_path('fonts'),
    'temp_dir' => storage_path('app/dompdf/tmp'),
    'chroot' => realpath(base_path()),
    'default_font' => 'xb-riyaz',
    'default_media_type' => 'screen',
    'default_paper_size' => 'A4',
    'default_paper_orientation' => 'portrait',
    'dpi' => 96,
    'font_height_ratio' => 1.1,
    'is_font_subsetting_enabled' => false,
    'is_unicode_enabled' => true,
    'is_remote_enabled' => true,
    'is_html5_parser_enabled' => true,

    'font_data' => [
        'xb-riyaz' => [
            'R' => 'xb-riyaz.ttf',
            'B' => 'xb-riyaz.ttf',
            'I' => 'xb-riyaz.ttf',
            'BI' => 'xb-riyaz.ttf',
            'useOTL' => 0xFF,
            'useKashida' => 75,
        ],
        'amiri' => [
            'R' => 'amiri-regular.ttf',
            'B' => 'amiri-regular.ttf',
            'I' => 'amiri-regular.ttf',
            'BI' => 'amiri-regular.ttf',
            'useOTL' => 0xFF,
            'useKashida' => 75,
        ]
    ]
];