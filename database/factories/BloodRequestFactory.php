<?php

namespace Database\Factories;

use App\Models\BloodRequest;
use App\Models\Donor;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BloodRequest>
 */
class BloodRequestFactory extends Factory
{
    public const HOSPITALS = [
        'City Hospital',
        'Care Medical Center',
        'Lifeline Clinic',
        'Aga Khan University Hospital',
        'Shifa International Hospital',
        'Jinnah Hospital',
        'Services Hospital',
        'Indus Hospital',
    ];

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
            'requester_id' => User::factory()->recipient(),
            'patient_name' => fake()->name(),
            'blood_group' => fake()->randomElement(Donor::BLOOD_GROUPS),
            'units_needed' => fake()->numberBetween(1, 5),
            'hospital' => fake()->randomElement(self::HOSPITALS),
            'city' => $city,
            'lat' => round($coords['lat'] + fake()->randomFloat(5, -0.06, 0.06), 7),
            'lng' => round($coords['lng'] + fake()->randomFloat(5, -0.06, 0.06), 7),
            'urgency' => fake()->randomElement(['normal', 'urgent', 'critical']),
            'status' => fake()->randomElement(['open', 'open', 'open', 'fulfilled', 'closed', 'flagged']),
            'needed_by' => fake()->dateTimeBetween('now', '+7 days'),
        ];
    }
}
