<?php

namespace App\Notifications;

use App\Services\SmsService;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class SharesIncreasedNotification extends Notification
{
    use Queueable;

    protected $amount;
    protected $newBalance;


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
    $message = "Dear {$notifiable->first_name}, your shares have been increased by GHS {$this->amount}. Your new balance is GHS {$this->newBalance}.";
    $message .= " Fair and Unity  Together we Build!.";

    // Send SMS via your service
    $smsService = new SmsService();
    $smsService->send($notifiable->number, $message);

    return $message;
}

}
