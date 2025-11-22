<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmsService
{
    protected $apiKey;
    protected $baseUrl;
    protected $balanceUrl;
    protected $senderId;

    public function __construct()
    {
        $this->apiKey = env('BULKSMSGH_API_KEY');
        $this->senderId = env('BULKSMSGH_SENDER_ID', 'FAIRNUNITY');
        $this->baseUrl = 'https://clientlogin.bulksmsgh.com/smsapi';
        $this->balanceUrl = 'https://clientlogin.bulksmsgh.com/api/balance/sms';
    }

    /**
     * Send an SMS message
     */
    public function send($to, $message)
    {
        try {
            $response = Http::get($this->baseUrl, [
                'key' => $this->apiKey,
                'to' => $to,
                'msg' => $message,
                'sender_id' => $this->senderId,
            ]);

            $statusCode = trim($response->body());

            // Interpret response codes
            $messageResponse = match ($statusCode) {
                '1000' => 'Message submitted successfully.',
                '1002' => 'SMS sending failed.',
                '1003' => 'Insufficient balance.',
                '1004' => 'Invalid API key.',
                '1005' => 'Invalid phone number.',
                '1006' => 'Invalid sender ID (must be <= 11 characters).',
                '1007' => 'Message scheduled for later delivery.',
                '1008' => 'Empty message.',
                default => 'Unknown response: ' . $statusCode,
            };

            Log::info("SMS sent to {$to}: {$messageResponse}");

            return [
                'status_code' => $statusCode,
                'message' => $messageResponse
            ];

        } catch (\Exception $e) {
            Log::error('SMS sending error: ' . $e->getMessage());
            return [
                'status_code' => 500,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Check SMS balance
     */
    public function getBalance()
    {
        try {
            $response = Http::get($this->balanceUrl, [
                'key' => $this->apiKey,
            ]);

            return $response->json() ?? $response->body();

        } catch (\Exception $e) {
            Log::error('SMS balance error: ' . $e->getMessage());
            return ['error' => 'Unable to retrieve balance'];
        }
    }
}
