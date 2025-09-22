<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\PasswordResetAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Services\MockTwilioService;
use Exception;

class PasswordResetController extends Controller
{
    const MAX_ATTEMPTS = 3;
    const CODE_EXPIRY_MINUTES = 10;

    protected $smsService;

    public function __construct()
    {
        // Use mock service
        $this->smsService = new MockTwilioService();
    }

    // Show phone number input form
    public function showForgotForm()
    {
        try {
            $balance = $this->smsService->getAccountBalance();

        } catch (Exception $e) {

        }

        return view('auth.forgot-password', [
            'request' => request(),
            'status' => session('status'),

        ]);
    }

    // Handle sending verification code
    public function sendResetCode(Request $request)
    {
        Log::info('password_reset_request_received', ['ip' => $request->ip()]);

        $request->validate([
            'phone_number' => 'required|string|digits:9',
        ], [
            'phone_number.digits' => __('messages.phone_number_length_error')
        ]);

        // Clean the input phone number
        $cleanedPhone = preg_replace('/[^0-9]/', '', $request->phone_number);

        Log::debug('cleaned_phone_number', ['original' => $request->phone_number, 'cleaned' => $cleanedPhone]);

        if (strlen($cleanedPhone) !== 9) {
            Log::warning('invalid_phone_number_length', ['phone' => $cleanedPhone, 'length' => strlen($cleanedPhone)]);
            return back()->withErrors(['phone_number' => __('messages.phone_number_length_error')])->withInput();
        }

        // Find user by phone number
        $user = User::where('phone_number', $cleanedPhone)->first();

        if (!$user) {
            Log::warning('phone_number_not_registered', ['phone' => $cleanedPhone]);
            return back()->withErrors(['phone_number' => __('messages.phone_number_not_registered')])->withInput();
        }

        // Generate verification code
        $code = rand(100000, 999999);
        $expiresAt = now()->addMinutes(self::CODE_EXPIRY_MINUTES);
        $phoneNumberWithCountryCode = '+972' . $cleanedPhone;

        Log::info('generated_reset_code', [
            'user_id' => $user->user_id,
            'phone' => $cleanedPhone,
            'code' => $code,
            'expires_at' => $expiresAt
        ]);

        // Send SMS via mock service
        $message = sprintf(__('messages.reset_code_message'), $code, self::CODE_EXPIRY_MINUTES);

        $smsResult = $this->smsService->sendSms($phoneNumberWithCountryCode, $message, $code);

        if (!$smsResult) {
            Log::error('sms_send_failed');
            return back()->withErrors(['sms' => __('messages.sms_send_failed')]);
        }

        // Store data in session
        Session::put('password_reset_data', [
            'code' => $code,
            'phone_number' => $cleanedPhone,
            'phone_number_with_country' => $phoneNumberWithCountryCode,
            'expires_at' => $expiresAt,
            'attempts' => 0,
            'user_id' => $user->user_id
        ]);

        $this->recordResetAttempt($cleanedPhone, 'code_sent');
        Log::info('password_reset_process_completed', ['user_id' => $user->user_id]);

return redirect()->route('password.verifyForm')->with('status', __('messages.verification_code_sent_dev'));    }

    // Show verification code input form
    public function showVerifyForm()
    {
        if (!Session::has('password_reset_data')) {
            return redirect()->route('password.forgot')->withErrors(['error' => __('messages.request_new_code')]);
        }

        $resetData = Session::get('password_reset_data');
        $phoneNumber = $resetData['phone_number'];
        $maskedPhone = substr($phoneNumber, 0, 3) . '****' . substr($phoneNumber, -2);

        return view('auth.verify-code', ['maskedPhone' => $maskedPhone]);
    }

    // Verify the code
    public function verifyCode(Request $request)
    {
        $request->validate([
            'code' => 'required|numeric'
        ], [
            'code.required' => __('messages.code_required'),
            'code.numeric' => __('messages.code_numeric')
        ]);

        $resetData = Session::get('password_reset_data');

        if (!$resetData) {
            return redirect()->route('password.forgot')->withErrors(['error' => __('messages.session_expired')]);
        }

        // Check attempt limit
        if ($resetData['attempts'] >= self::MAX_ATTEMPTS) {
            $this->recordResetAttempt($resetData['phone_number'], 'max_attempts_reached');
            Session::forget('password_reset_data');
            return redirect()->route('password.forgot')->withErrors(['error' => __('messages.max_attempts_exceeded')]);
        }

        // Check code expiry
        if (now()->gt($resetData['expires_at'])) {
            Session::forget('password_reset_data');
            return back()->withErrors(['code' => __('messages.code_expired')]);
        }

        // Increment attempts
        $resetData['attempts']++;
        Session::put('password_reset_data', $resetData);

        if ($request->code != $resetData['code']) {
            $this->recordResetAttempt($resetData['phone_number'], 'wrong_code');

            $remainingAttempts = self::MAX_ATTEMPTS - $resetData['attempts'];
            $message = $remainingAttempts > 0
                ? sprintf(__('messages.wrong_code'), $remainingAttempts)
                : __('messages.max_attempts_exceeded');

            return back()->withErrors(['code' => $message]);
        }

        // Code is correct, redirect to reset password form
        return redirect()->route('password.resetForm');
    }

    // Show password reset form
    public function showResetForm()
    {
        if (!Session::has('password_reset_data')) {
            return redirect()->route('password.forgot')->withErrors(['error' => __('messages.request_new_code')]);
        }

        return view('auth.reset-password');
    }

    // Handle password reset
    public function resetPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|string|min:6|confirmed'
        ], [
            'password.required' => __('messages.password_required'),
            'password.min' => __('messages.password_min'),
            'password.confirmed' => __('messages.password_confirmed')
        ]);

        $resetData = Session::get('password_reset_data');

        if (!$resetData) {
            return redirect()->route('password.forgot')->withErrors(['error' => __('messages.session_expired')]);
        }

        // Find user by phone number
        $user = User::where('phone_number', $resetData['phone_number'])->first();

        if (!$user) {
            return back()->withErrors(['error' => __('messages.user_not_found')]);
        }

        // Update password
        $user->password_hash = Hash::make($request->password);
        $user->save();

        $this->recordResetAttempt($resetData['phone_number'], 'password_reset_success');
        Session::forget('password_reset_data');

        return redirect()->route('login')->with('status', __('messages.password_updated_successfully'));
    }

    // Record reset attempt
    private function recordResetAttempt($phoneNumber, $action)
    {
        try {
            // Attempt to record in the database
            PasswordResetAttempt::create([
                'phone_number' => $phoneNumber,
                'action' => $action,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent()
            ]);
        } catch (\Exception $e) {
            // Log the error without stopping the process
            Log::warning('failed_to_record_reset_attempt', ['error' => $e->getMessage()]);

            // Log the attempt as a fallback
            Log::info('password_reset_attempt', [
                'phone_number' => $phoneNumber,
                'action' => $action,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'timestamp' => now()
            ]);
        }
    }

    // Debug page
    public function debugPage()
{
    $logs = $this->smsService->getSmsLogs();
    return view('auth.debug', compact('logs'));
}

    // Clear all codes
   public function clearCodes()
{
    $this->smsService->clearCodes();
    return redirect()->route('password.debug')->with('status', __('messages.all_codes_cleared'));
}
}
