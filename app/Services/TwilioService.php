<?php

namespace App\Services;

use Twilio\Rest\Client;
use Illuminate\Support\Facades\Log;

class TwilioService
{
    protected $sid;
    protected $token;
    protected $fromNumber;
    protected $client;

    public function __construct()
    {
        $this->sid = env('TWILIO_SID');
        $this->token = env('TWILIO_AUTH_TOKEN');
        $this->fromNumber = env('TWILIO_PHONE_NUMBER');

        $this->client = new Client($this->sid, $this->token);
    }

    public function sendSMS($to, $message)
    {
        try {
            $toNumber = $this->formatNumber($to);

            if (!$toNumber) {
                return [
                    'success' => false,
                    'error' => 'رقم الهاتف غير صحيح'
                ];
            }

            // التحقق من أن الرقم مفعل في Twilio (لحساب trial)
            if (!$this->isNumberVerified($toNumber)) {
                return [
                    'success' => false,
                    'error' => 'الرقم غير مفعل في Twilio. يرجى التفعيل أولاً.'
                ];
            }

            $message = $this->client->messages->create(
                $toNumber,
                [
                    'from' => $this->fromNumber,
                    'body' => $message
                ]
            );

            return [
                'success' => true,
                'message_sid' => $message->sid
            ];

        } catch (\Exception $e) {
            $error = $this->handleTwilioError($e);
            return [
                'success' => false,
                'error' => $error
            ];
        }
    }

    private function isNumberVerified($phoneNumber)
    {
        // قائمة بالأرقام المفعلة في Twilio
        $verifiedNumbers = [
            '+970595884757', // الرقم الفلسطيني
            '+970592345678', // أضف أرقام أخرى إذا needed
        ];

        return in_array($phoneNumber, $verifiedNumbers);
    }

    private function handleTwilioError($e)
    {
        $errorCode = $e->getCode();

        switch ($errorCode) {
            case 21211:
                return 'رقم الهاتف غير صحيح';
            case 21608:
                return 'الرقم غير مفعل في Twilio. يرجى التفعيل من لوحة التحكم.';
            case 21614:
                return 'الرقم غير مصرح به';
            default:
                return 'فشل إرسال الرسالة: ' . $e->getMessage();
        }
    }

    private function formatNumber($phone)
    {
        $phone = preg_replace('/[^0-9]/', '', $phone);

        if (preg_match('/^0[5-9]\d{8}$/', $phone)) {
            return '+970' . substr($phone, 1);
        }
        elseif (preg_match('/^970[5-9]\d{7}$/', $phone)) {
            return '+' . $phone;
        }
        elseif (preg_match('/^[5-9]\d{8}$/', $phone)) {
            return '+970' . $phone;
        }

        return false;
    }
}
