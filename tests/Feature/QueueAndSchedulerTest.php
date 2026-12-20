<?php

namespace Tests\Feature;

use App\Jobs\DispatchEmergencyRequestAlerts;
use App\Models\BloodRequest;
use App\Models\Donor;
use App\Models\User;
use App\Notifications\DonorAcceptedRequestNotification;
use App\Notifications\DonorEligibilityReminder;
use App\Notifications\EmergencyBloodRequestAlert;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class QueueAndSchedulerTest extends TestCase
{
    use RefreshDatabase;

    public function test_creating_request_dispatches_queued_alert_job(): void
    {
        Queue::fake();

        $recipient = User::factory()->recipient()->create();

        $this->actingAs($recipient)->post('/requests', [
            'patient_name' => 'Test Patient',
            'hospital' => 'City Hospital',
            'blood_group' => 'O+',
            'units_needed' => 2,
            'city' => 'Karachi',
            'urgency' => 'critical',
        ])->assertRedirect();

        Queue::assertPushed(DispatchEmergencyRequestAlerts::class);
    }

    public function test_alert_job_notifies_only_eligible_available_matching_donors(): void
    {
        Notification::fake();

        $recipient = User::factory()->recipient()->create(['city' => 'Karachi']);
        $eligibleDonor = Donor::factory()->eligible()->create([
            'blood_group' => 'O+',
            'is_available' => true,
        ]);
        $cooldownDonor = Donor::factory()->inCooldown()->create([
            'blood_group' => 'O+',
            'is_available' => true,
        ]);
        $wrongGroupDonor = Donor::factory()->eligible()->create([
            'blood_group' => 'AB-',
            'is_available' => true,
        ]);

        $bloodRequest = BloodRequest::factory()->create([
            'requester_id' => $recipient->id,
            'blood_group' => 'O+',
            'status' => 'open',
        ]);

        (new DispatchEmergencyRequestAlerts($bloodRequest))->handle();

        Notification::assertSentTo($eligibleDonor->user, EmergencyBloodRequestAlert::class);
        Notification::assertNotSentTo($cooldownDonor->user, EmergencyBloodRequestAlert::class);
        Notification::assertNotSentTo($wrongGroupDonor->user, EmergencyBloodRequestAlert::class);

        $this->assertDatabaseHas('notifications', [
            'user_id' => $eligibleDonor->user_id,
            'request_id' => $bloodRequest->id,
            'channel' => 'email',
            'status' => 'sent',
        ]);
    }

    public function test_donor_accepting_request_notifies_recipient(): void
    {
        Notification::fake();

        $recipient = User::factory()->recipient()->create();
        $donor = Donor::factory()->eligible()->create(['blood_group' => 'A+']);
        $bloodRequest = BloodRequest::factory()->create([
            'requester_id' => $recipient->id,
            'blood_group' => 'A+',
            'status' => 'open',
        ]);

        $this->actingAs($donor->user)
            ->post(route('requests.respond', $bloodRequest), ['status' => 'accepted'])
            ->assertRedirect();

        Notification::assertSentTo($recipient, DonorAcceptedRequestNotification::class);
    }

    public function test_eligibility_reminder_scheduler_command_notifies_eligible_donors_once(): void
    {
        Notification::fake();

        $eligibleDonor = Donor::factory()->create([
            'last_donation_date' => now()->subDays(95)->toDateString(),
        ]);
        $cooldownDonor = Donor::factory()->create([
            'last_donation_date' => now()->subDays(30)->toDateString(),
        ]);

        $this->artisan('bloodlink:send-eligibility-reminders')->assertSuccessful();

        Notification::assertSentToTimes($eligibleDonor->user, DonorEligibilityReminder::class, 1);
        Notification::assertNotSentTo($cooldownDonor->user, DonorEligibilityReminder::class);

        // Running again should not duplicate the reminder
        $this->artisan('bloodlink:send-eligibility-reminders')->assertSuccessful();
        Notification::assertSentToTimes($eligibleDonor->user, DonorEligibilityReminder::class, 1);
    }

    public function test_close_expired_requests_scheduler_command(): void
    {
        $expiredRequest = BloodRequest::factory()->create([
            'status' => 'open',
            'needed_by' => now()->subHour(),
        ]);
        $activeRequest = BloodRequest::factory()->create([
            'status' => 'open',
            'needed_by' => now()->addDays(2),
        ]);

        $this->artisan('bloodlink:close-expired-requests')->assertSuccessful();

        $this->assertEquals('expired', $expiredRequest->fresh()->status);
        $this->assertEquals('open', $activeRequest->fresh()->status);
    }
}
