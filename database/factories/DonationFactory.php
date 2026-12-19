<?php

namespace Database\Factories;

use App\Models\BloodRequest;
use App\Models\Donation;
use App\Models\Donor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Donation>
 */
class DonationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'donor_id' => Donor::factory(),
            'donation_date' => fake()->dateTimeBetween('-18 months', '-1 week')->format('Y-m-d'),
            'location' => fake()->randomElement(BloodRequestFactory::HOSPITALS),
            'request_id' => fake()->boolean(60) ? BloodRequest::factory() : null,
        ];
    }
}
