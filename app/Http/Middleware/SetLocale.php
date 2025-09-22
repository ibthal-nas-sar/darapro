<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        $locale = $request->cookie('locale') ?? session('locale') ?? 'ar';

        if ($request->is('lang/switch') && $request->has('lang')) {
            $locale = $request->input('lang');
        }

        if (in_array($locale, ['ar', 'en'])) {
            app()->setLocale($locale);
            session()->put('locale', $locale);

            view()->share('current_locale', $locale);


            if ($request->cookie('locale') !== $locale) {
                Cookie::queue('locale', $locale, 60 * 24 * 365);
            }
        }

        return $next($request);
    }
}
