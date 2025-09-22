<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('id_number', 'password');
        $selectedRole = $request->input('role');

        Log::info('Login attempt with id_number: ' . $credentials['id_number'] . ', role: ' . $selectedRole);

        $roleMap = [
            'user' => 'User',
            'admin' => 'Admin',
        ];
        $expectedRole = $roleMap[$selectedRole] ?? null;

        if (!$expectedRole) {
            Log::error('Invalid role selected: ' . $selectedRole);
            return redirect()->back()->with('error', __('messages.invalid_role_selected'));
        }

        $user = User::where('id_number', $credentials['id_number'])->first();
        Log::info('User found: ' . json_encode($user));

        if ($user && Hash::check($credentials['password'], $user->password_hash)) {
            Auth::login($user);

            // Add audit log with standardized action key
            AuditLog::create([
                'user_id' => $user->user_id,
                'action' => 'login',
                'timestamp' => now(),
                'is_read' => 0
            ]);
            Log::info('Login successful with audit log created for user_id: ' . $user->user_id);

            if ($user->hasRole($expectedRole)) {
                Log::info('Role matched. Redirecting to dashboard for role: ' . $expectedRole);
                if ($expectedRole === 'User') {
                    return redirect()->intended('/dashboard/user');
                } elseif ($expectedRole === 'Admin') {
                    return redirect()->intended('/dashboard/admin');
                }
            }

            Log::warning('Role mismatch for id_number: ' . $user->id_number . '. Expected: ' . $expectedRole . ', Actual: ' . ($user->role ? $user->role->role_name : 'No role'));
            Auth::logout();
            return redirect('/login')->with('error', __('messages.no_access_for_role'));
        }

        Log::error('Login failed for id_number: ' . $credentials['id_number'] . '. User: ' . json_encode($user));
        return redirect('/login')->with('error', __('messages.invalid_credentials'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        return redirect('/login');
    }
}
