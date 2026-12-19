<?php

namespace Database\Factories;

use App\Models\BloodRequest;
use App\Models\Donor;
use App\Models\RequestResponse;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RequestResponse>
 */
class RequestResponseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $status = fake()->randomElement(['accepted', 'declined', 'pending']);

        return [
            'request_id' => BloodRequest::factory(),
            'donor_id' => Donor::factory(),
            'status' => $status,
            'responded_at' => $status === 'pending' ? null : fake()->dateTimeBetween('-5 days', 'now'),
        ];
    }
}
