<?php

namespace App\Notifications;

use App\Services\SmsService;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class WelfareCreditNotification extends Notification
{
    use Queueable;

    public $amount;
    public $newBalance;
    

    /**
     * Create a new notification instance.
     */
    public function __construct($amount, $newBalance)
    {
        $this->amount = $amount;
        $this->newBalance = $newBalance;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['sms'];
    }

    /**
     * Get the mail representation of the notification.
     */
       public function toSms($notifiable)
{
    $message = "Dear {$notifiable->first_name}, your Welfare has been increased by GHS {$this->amount}. Your new balance is GHS {$this->newBalance}.";
    $message .= " Fair and Unity  Together we Build!.";

    // Send SMS via your service
    $smsService = new SmsService();
    $smsService->send($notifiable->number, $message);

    return $message;
}

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
