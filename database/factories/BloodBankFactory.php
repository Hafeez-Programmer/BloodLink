<?php

namespace Database\Factories;

use App\Models\BloodBank;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BloodBank>
 */
class BloodBankFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $city = fake()->randomElement(array_keys(UserFactory::CITIES));
        $coords = UserFactory::CITIES[$city];

        return [
            'user_id' => User::factory()->bloodBank(),
            'name' => fake()->randomElement(['City', 'Red Crescent', 'Lifeline', 'Care Medical', 'Central', 'National']) . ' Blood Bank',
            'city' => $city,
            'lat' => round($coords['lat'] + fake()->randomFloat(5, -0.05, 0.05), 7),
            'lng' => round($coords['lng'] + fake()->randomFloat(5, -0.05, 0.05), 7),
            'is_verified' => fake()->boolean(75),
            'contact' => '+92-21-' . fake()->numerify('########'),
        ];
    }
}
