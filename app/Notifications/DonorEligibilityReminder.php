<?php

namespace App\Notifications;

use App\Models\Donor;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class DonorEligibilityReminder extends Notification implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    /** @var list<int> */
    public array $backoff = [60, 300];

    public function __construct(public Donor $donor)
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
        $cooldown = (int) config('bloodlink.eligibility_cooldown_days', 90);

        return (new MailMessage)
            ->subject('You Are Eligible to Donate Blood Again — BloodLink')
            ->greeting("Hello {$notifiable->full_name},")
            ->line("Your {$cooldown}-day recovery period since your last donation is complete, and you are now eligible to donate **{$this->donor->blood_group}** blood again.")
            ->line('Toggle your availability on your dashboard to help patients in nearby emergencies.')
            ->action('Open Donor Dashboard', route('donor.dashboard'))
            ->line('Note: Final medical screening is always performed at the hospital or blood bank.');
    }
}
