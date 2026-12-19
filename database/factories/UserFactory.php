<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    public const CITIES = [
        'Karachi' => ['lat' => 24.8607, 'lng' => 67.0011],
        'Lahore' => ['lat' => 31.5204, 'lng' => 74.3587],
        'Islamabad' => ['lat' => 33.6844, 'lng' => 73.0479],
        'Rawalpindi' => ['lat' => 33.5651, 'lng' => 73.0169],
        'Faisalabad' => ['lat' => 31.4504, 'lng' => 73.1350],
        'Multan' => ['lat' => 30.1575, 'lng' => 71.5249],
    ];

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $city = fake()->randomElement(array_keys(self::CITIES));
        $coords = self::CITIES[$city];

        return [
            'full_name' => fake()->name(),
            'phone' => '+92-3' . fake()->numerify('##-#######'),
            'email' => fake()->unique()->safeEmail(),
            'role' => fake()->randomElement(['donor', 'recipient']),
            'city' => $city,
            'lat' => round($coords['lat'] + fake()->randomFloat(5, -0.08, 0.08), 7),
            'lng' => round($coords['lng'] + fake()->randomFloat(5, -0.08, 0.08), 7),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    public function donor(): static
    {
        return $this->state(fn () => ['role' => 'donor']);
    }

    public function recipient(): static
    {
        return $this->state(fn () => ['role' => 'recipient']);
    }

    public function bloodBank(): static
    {
        return $this->state(fn () => ['role' => 'blood_bank']);
    }

    public function admin(): static
    {
        return $this->state(fn () => ['role' => 'admin']);
    }

    public function unverified(): static
    {
        return $this->state(fn () => ['email_verified_at' => null]);
    }
}
