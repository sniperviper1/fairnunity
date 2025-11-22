<?php

namespace App\Notifications\Channels;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmsChannel
{
    public function send($notifiable, $notification)
    {
        if (! method_exists($notification, 'toSms')) {
            return;
        }

        $message   = $notification->toSms($notifiable);
        $phone     = $notifiable->number;              // or $notifiable->phone depending on your model
        $apiKey    = env('BULKSMSGH_API_KEY');
        $senderId  = env('BULKSMSGH_SENDER_ID', 'FAIRNUNITY'); // ≤ 11 chars

        $url = 'https://clientlogin.bulksmsgh.com/smsapi';

        try {
            $response = Http::get($url, [
                'key'       => $apiKey,
                'to'        => $phone,
                'msg'       => $message,
                'sender_id' => $senderId,
            ]);

            $code = trim($response->body());
            Log::info('BulkSMSGH API response', [
                'to'         => $phone,
                'status_code'=> $code,
            ]);

            // you could interpret $code and handle failure cases:
            // 1000 = success, 1002 = failed, etc.
        } catch (\Exception $e) {
            Log::error('SMS sending error', [
                'to'     => $phone,
                'error'  => $e->getMessage(),
            ]);
        }
    }
}
