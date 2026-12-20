<?php

namespace App\Notifications;

use App\Models\BloodRequest;
use App\Models\Donor;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class DonorAcceptedRequestNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    /** @var list<int> */
    public array $backoff = [60, 300];

    public function __construct(
        public BloodRequest $bloodRequest,
        public Donor $donor
    ) {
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
        $donorUser = $this->donor->user;
        $contactLine = $this->donor->contact_visibility === 'hidden'
            ? 'The donor prefers coordination via BloodLink email alerts.'
            : "**Donor Phone:** {$donorUser->phone}";

        return (new MailMessage)
            ->subject("A {$this->donor->blood_group} Donor Accepted Your Request!")
            ->greeting("Hello {$notifiable->full_name},")
            ->line("Good news! **{$donorUser->full_name}** ({$this->donor->blood_group}) has accepted your emergency blood request for **{$this->bloodRequest->hospital}**.")
            ->line($contactLine)
            ->action('View Request Details', route('requests.show', $this->bloodRequest))
            ->line('Please coordinate promptly with the hospital blood bank.');
    }
}
