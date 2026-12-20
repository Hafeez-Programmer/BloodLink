<?php

namespace App\Notifications;

use App\Models\BloodRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class EmergencyBloodRequestAlert extends Notification implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    /** @var list<int> */
    public array $backoff = [60, 300];

    public function __construct(public BloodRequest $bloodRequest)
    {
        $this->onQueue('notifications');
    }

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $urgency = strtoupper($this->bloodRequest->urgency);

        return (new MailMessage)
            ->subject("[{$urgency}] {$this->bloodRequest->blood_group} Blood Needed at {$this->bloodRequest->hospital}")
            ->greeting("Hello {$notifiable->full_name},")
            ->line("An emergency request for **{$this->bloodRequest->blood_group}** blood ({$this->bloodRequest->units_needed} unit(s)) has been posted near you.")
            ->line("**Hospital:** {$this->bloodRequest->hospital}, {$this->bloodRequest->city}")
            ->line('Your phone number stays completely private unless you choose to accept this request.')
            ->action('View Request & Respond', route('requests.show', $this->bloodRequest))
            ->line('Thank you for being part of the BloodLink lifesaving network.');
    }
}
