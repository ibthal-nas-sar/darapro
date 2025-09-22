<?php

namespace App\Services;

use Twilio\Rest\Client;

class SmsService
{
    protected $twilio;

    public function __construct()
    {
        $this->twilio = new Client(
            env('TWILIO_SID'),
            env('TWILIO_AUTH_TOKEN')
        );
    }

    public function sendSms($to, $message)
    {
        return $this->twilio->messages->create(
            $to,
            [
                'from' => env('TWILIO_PHONE_NUMBER'),
                'body' => $message
            ]
        );
    }
    public function sendOtp($to, $code)
{
    try {
        $from = env('TWILIO_PHONE_NUMBER');

        if (empty($from)) {
            throw new \Exception('رقم هاتف Twilio مفقود في ملف .env');
        }

        if (empty($to)) {
            throw new \Exception('رقم الهاتف المستلم مفقود');
        }

        $message = "رمز التحقق الخاص بك هو: $code. صالح لمدة 30 دقيقة.";
        return $this->twilio->messages->create(
            $to,
            [
                'from' => $from,
                'body' => $message
            ]
        );
    } catch (RestException $e) {
        Log::error('فشل إرسال رسالة SMS (OTP): ' . $e->getMessage(), [
            'to' => $to,
            'code' => $code,
            'twilio_error_code' => $e->getCode(),
            'http_status' => $e->getStatusCode()
        ]);
        throw $e;
    }
}
}
