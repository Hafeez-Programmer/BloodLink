<?php

namespace Database\Factories;

use App\Models\Donor;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Donor>
 */
class DonorFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $hasDonated = fake()->boolean(75);

        return [
            'user_id' => User::factory()->donor(),
            'blood_group' => fake()->randomElement(Donor::BLOOD_GROUPS),
            'last_donation_date' => $hasDonated ? fake()->dateTimeBetween('-1 year', '-10 days')->format('Y-m-d') : null,
            'is_available' => fake()->boolean(80),
            'contact_visibility' => fake()->randomElement(['accepted_only', 'accepted_only', 'public', 'hidden']),
        ];
    }

    public function eligible(): static
    {
        return $this->state(fn () => [
            'last_donation_date' => fake()->optional(0.7)->dateTimeBetween('-1 year', '-95 days')?->format('Y-m-d'),
            'is_available' => true,
        ]);
    }

    public function inCooldown(): static
    {
        return $this->state(fn () => [
            'last_donation_date' => fake()->dateTimeBetween('-80 days', '-5 days')->format('Y-m-d'),
            'is_available' => false,
        ]);
    }
}
