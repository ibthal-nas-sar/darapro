<?php

return [
    'supportedLocales' => [
        'ar' => [
            'name' => 'Arabic',
            'script' => 'Arab',
            'native' => 'العربية',
            'regional' => 'ar_SA',
            'dir' => 'rtl',
        ],
        'en' => [
            'name' => 'English',
            'script' => 'Latn',
            'native' => 'English',
            'regional' => 'en_US',
            'dir' => 'ltr',
        ],
    ],
    'useAcceptLanguageHeader' => false,
    'hideDefaultLocaleInURL' => false,
    'defaultLocale' => 'ar',
    'translateRoutes' => true,
    'localesOrder' => [],
    'localesMapping' => [],
    'utf8suffix' => '.UTF-8',
    'urlsIgnored' => ['/skipped'],
];
