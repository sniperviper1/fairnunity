<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;

class MemberOnBordingNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $member;
    protected $account;

    /**
     * Create a new notification instance.
     */
    public function __construct($member, $account)
    {
        $this->member = $member;
        $this->account = $account;
    }

    /**
     * Determine which channels to send through.
     */
    public function via($notifiable)
    {
        return ['sms']; // custom SMS channel (we’ll define next)
    }

    /**
     * Prepare the SMS message content.
     */
    public function toSms($notifiable)
    {
        $message = "Welcome to {$this->account['association_name']}!\n\n";
        $message .= "Dear {$this->member->first_name}, your membership registration was successful.\n";
        $message .= "Membership ID: {$this->account['membershipId']}\n";
        $message .= "Account No: {$this->account['account_no']}\n";
        $message .= "Main Balance: GH₵{$this->account['balance']}\n";
        $message .= "Welfare: GH₵{$this->account['welfare']}\n";
        $message .= "Shares: GH₵{$this->account['shares']}\n";
        $message .= "Special Contribution: GH₵{$this->account['special']}\n\n";
        $message .= "Thank you for joining us — Together We Build!";

        Log::info('Member onboarding SMS prepared', ['number' => $this->member->number]);

        return $message;
    }
}
