<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'full_name' => ['required', 'string', 'max:100'],
            'id_number' => ['required', 'string', 'max:9', 'unique:' . User::class],
            'phone_number' => ['required', 'string', 'max:9', 'unique:' . User::class],
            'location' => ['required', 'string', 'max:50'],
            'family_members' => ['nullable', 'integer', 'min:0'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()->min(8)->letters()->mixedCase()->numbers()],
        ], [
            'full_name.max' => 'الاسم الكامل يجب ألا يتجاوز 100 حرف.',
            'id_number.max' => 'رقم الهوية يجب ألا يتجاوز 9 أرقام.',
            'id_number.unique' => 'رقم الهوية هذا مستخدم بالفعل، يرجى استخدام رقم مختلف.',
            'phone_number.max' => 'رقم الهاتف يجب ألا يتجاوز 9 أرقام.',
            'phone_number.unique' => 'رقم الهاتف هذا مستخدم بالفعل، يرجى استخدام رقم مختلف.',
            'location.max' => 'العنوان يجب ألا يتجاوز 50 حرفًا.',
            'password.mixed' => 'كلمة المرور يجب أن تحتوي على 8 أحرف على الأقل، وحرف كبير، وحرف صغير، ورقم.',
            'password.confirmed' => 'كلمة المرور وتأكيد كلمة المرور غير متطابقتين.',
        ]);

        // إنشاء المستخدم مع دور افتراضي (User)
        $user = User::create([
            'full_name' => $request->full_name,
            'id_number' => $request->id_number,
            'phone_number' => $request->phone_number,
            'location' => $request->location,
            'family_members' => $request->family_members,
            'password_hash' => Hash::make($request->password),
            'role_id' => 1, // افتراضي: User (قد تحتاجين تعديله حسب جدول الأدوار)
        ]);

        event(new Registered($user));

        Auth::login($user);

        // التوجيه إلى لوحة المستخدم الافتراضية
        return redirect()->route('dashboard.user'); // توجيه إلى /dashboard/user
    }
}
