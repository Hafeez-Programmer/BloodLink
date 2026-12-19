<?php

namespace Database\Factories;

use App\Models\BloodRequest;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Notification>
 */
class NotificationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $status = fake()->randomElement(['sent', 'sent', 'pending', 'failed']);

        return [
            'user_id' => User::factory(),
            'request_id' => fake()->boolean(80) ? BloodRequest::factory() : null,
            'channel' => fake()->randomElement(['email', 'email', 'in_app']),
            'sent_at' => $status === 'sent' ? fake()->dateTimeBetween('-7 days', 'now') : null,
            'status' => $status,
        ];
    }
}
