<?php

namespace Database\Factories;

use App\Models\BloodBank;
use App\Models\Donor;
use App\Models\Inventory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Inventory>
 */
class InventoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'blood_bank_id' => BloodBank::factory(),
            'blood_group' => fake()->randomElement(Donor::BLOOD_GROUPS),
            'units_available' => fake()->numberBetween(0, 30),
        ];
    }
}
