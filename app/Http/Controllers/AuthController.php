<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('login');
    }


    public function login(Request $request)
{
    $credentials = $request->only('id_number', 'password');
    dd($credentials, Auth::attempt($credentials)); // طباعة البيانات المرسلة ونتيجة التحقق
    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return redirect()->route('dashboard');
    }
    return back()->withErrors(['id_number' => 'بيانات الدخول غير صحيحة']);
}

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}
