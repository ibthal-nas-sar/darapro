<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class LocaleMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $locale = session('locale', 'ar');
        App::setLocale($locale);

        // تمرير اللغة الحالية إلى العرض
        view()->share('currentLocale', $locale);

        return $next($request);
    }
}
