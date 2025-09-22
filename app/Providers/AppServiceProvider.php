<?php

namespace App\Providers;

use Illuminate\Support\Facades\App;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot()
    {
        App::setLocale(session()->get('locale', 'ar')); // الافتراضي هو 'ar' إذا لم يتم التعيين
    }
}
