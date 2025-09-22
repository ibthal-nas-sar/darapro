<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PasswordController extends Controller
{
    public function update(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|different:current_password',
            'new_password_confirmation' => 'required|same:new_password',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password_hash)) {
            return redirect()->route('profile.show')->with('error', 'كلمة المرور الحالية غير صحيحة.');
        }

        $user->password_hash = Hash::make($request->new_password);
        $user->save();
        AuditLog::create(['user_id' => $user->user_id, 'action' => 'تغيير كلمة المرور', 'timestamp' => now()]);

        return redirect()->route('profile.show')->with('success', 'تم تغيير كلمة المرور بنجاح!');
    }
}
