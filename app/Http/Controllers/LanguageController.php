<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Cookie;

class LanguageController extends Controller
{
    public function switchLanguage(Request $request)
    {
        $locale = $request->input('lang', 'ar');

        if (in_array($locale, ['ar', 'en'])) {
            // تحديث الجلسة
            Session::put('locale', $locale);
            App::setLocale($locale);

            // إنشاء كوكيز لمدة سنة
            $cookie = Cookie::make('locale', $locale, 60 * 24 * 365);

            return response()->json([
                'status' => 'success',
                'locale' => $locale,
                'translations' => trans('messages'),
            ])->withCookie($cookie);
        }

        return response()->json([
            'status' => 'error',
            'message' => __('messages.invalid_locale', [], 'en')
        ], 400);
    }
}
