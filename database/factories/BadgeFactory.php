<?php

namespace Database\Factories;

use App\Models\Badge;
use App\Models\Donor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Badge>
 */
class BadgeFactory extends Factory
{
    public const BADGE_TYPES = [
        'first_drop',
        'life_saver',
        '5x_hero',
        'streak_3',
        'rapid_responder',
    ];

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'donor_id' => Donor::factory(),
            'badge_type' => fake()->randomElement(self::BADGE_TYPES),
            'awarded_on' => fake()->dateTimeBetween('-1 year', 'now')->format('Y-m-d'),
        ];
    }
}
