<?php

use Illuminate\Support\Facades\Facade;
use Illuminate\Support\ServiceProvider;

return [
    'name' => env('APP_NAME', 'Dara App'),
    'env' => env('APP_ENV', 'local'),
    'debug' => (bool) env('APP_DEBUG', true),
    'url' => env('APP_URL', 'http://localhost'),
    'asset_url' => env('ASSET_URL'),
    'timezone' => env('APP_TIMEZONE', 'Asia/Riyadh'), // مناسب للغزة أيضًا (توقيت فلسطين)
    'locale' => env('APP_LOCALE', 'ar'), // العربية كلغة افتراضية
    'fallback_locale' => env('APP_FALLBACK_LOCALE', 'en'), // العربية كلغة احتياطية بدلاً من الإنجليزية لتتناسب مع احتياجاتك
    'faker_locale' => env('APP_FAKER_LOCALE', 'ar_EG'), // تغيير إلى عربي مصري لدعم النصوص العربية في البيانات المزيفة
    'key' => env('APP_KEY'),
    'cipher' => 'AES-256-CBC',
    'maintenance' => [
        'driver' => env('APP_MAINTENANCE_DRIVER', 'file'),
    ],
    'providers' => ServiceProvider::defaultProviders()->merge([
        \App\Providers\AppServiceProvider::class,
        \App\Providers\AuthServiceProvider::class,
        \App\Providers\EventServiceProvider::class,
        \App\Providers\FortifyServiceProvider::class,
        \App\Providers\RouteServiceProvider::class,
        Barryvdh\DomPDF\ServiceProvider::class,
        App\Providers\ArabicTextServiceProvider::class,
    ])->toArray(),
    'aliases' => Facade::defaultAliases()->merge([
        // يمكنك إضافة الـ Aliases إذا لزم الأمر، لكن الآن لا حاجة لتعديل
        'PDF' => Barryvdh\DomPDF\Facade\Pdf::class,
    ])->toArray(),
];