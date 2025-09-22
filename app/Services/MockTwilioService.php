<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class MockTwilioService
{
    protected $from;
    protected $logFile = 'sms_logs.json';

    public function __construct()
    {
        $this->from = env('TWILIO_PHONE_NUMBER', '+1234567890');
        $this->ensureLogFileExists();
    }

    protected function ensureLogFileExists()
    {
        if (!Storage::exists($this->logFile)) {
            Storage::put($this->logFile, json_encode([]));
        }
    }

    public function sendSms($to, $message, $code = null)
    {
        try {
            // إذا لم يتم تمرير الرمز، حاول استخراجه من الرسالة
            if (!$code) {
                preg_match('/\b(\d{6})\b/', $message, $matches);
                $code = $matches[1] ?? null;
            }

            if ($code) {
                // حفظ الرمز في ملف منفصل
                $this->saveCodeToFile($to, $code);

                // حفظ في سجل الرسائل
                $this->saveToSmsLog($to, $code, $message);
            }

            Log::info("mock_twilio_sms", [
                'to' => $to,
                'from' => $this->from,

                'code' => $code
            ]);

            return true;

        } catch (\Exception $e) {
            Log::error('mock_twilio_error', ['error' => $e->getMessage()]);
            return false;
        }
    }

    protected function saveCodeToFile($to, $code)
    {
        $codesFile = 'sms_codes.json';
        $codes = [];

        if (Storage::exists($codesFile)) {
            $codes = json_decode(Storage::get($codesFile), true) ?? [];
        }

        $codes[$to] = [
            'code' => $code,
            'expires_at' => now()->addMinutes(10)->toDateTimeString()
        ];

        Storage::put($codesFile, json_encode($codes));
    }

    protected function saveToSmsLog($to, $code, $message)
    {
        $logs = [];

        if (Storage::exists($this->logFile)) {
            $logs = json_decode(Storage::get($this->logFile), true) ?? [];
        }

        $logs[] = [
            'to' => $to,
            'code' => $code,
            'message' => $message,
            'timestamp' => now()->toDateTimeString(),
            'status' => 'delivered'
        ];

        // حفظ آخر 50 رسالة فقط
        $logs = array_slice($logs, -50);
        Storage::put($this->logFile, json_encode($logs));
    }

    public function getAccountBalance()
    {
        return '100.00 USD (MOCK TWILIO)';
    }

    public function getSmsLogs()
    {
        if (!Storage::exists($this->logFile)) {
            return [];
        }

        return json_decode(Storage::get($this->logFile), true) ?? [];
    }

    public function verifyCode($phoneNumber, $code)
    {
        $codesFile = 'sms_codes.json';

        if (!Storage::exists($codesFile)) {
            return false;
        }

        $codes = json_decode(Storage::get($codesFile), true) ?? [];
        $storedCode = $codes[$phoneNumber]['code'] ?? null;

        return $storedCode === $code;
    }

    public function clearCodes()
    {
        $files = ['sms_codes.json', 'sms_logs.json'];

        foreach ($files as $file) {
            if (Storage::exists($file)) {
                Storage::delete($file);
            }
        }

        // إعادة إنشاء الملفات الفارغة
        Storage::put('sms_codes.json', json_encode([]));
        Storage::put('sms_logs.json', json_encode([]));
    }
}
