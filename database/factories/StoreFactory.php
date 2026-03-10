<?php

namespace Database\Factories;

use App\Models\Store;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Store>
 */
class StoreFactory extends Factory
{
    protected $model = Store::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->company() . ' Store';

        return [
            'name' => $name,
            'slug' => Str::slug($name . '-' . fake()->unique()->numberBetween(100, 9999)),
            'franchise_number' => 'FR-' . fake()->unique()->numberBetween(1000, 9999),
            'primary_color' => fake()->hexColor(),
            'secondary_color' => fake()->hexColor(),
            'address' => fake()->streetAddress(),
            'city' => fake()->city(),
            'state' => fake()->state(),
            'zip_code' => fake()->postcode(),
            'phone' => fake()->phoneNumber(),
            'email' => fake()->unique()->companyEmail(),
            'is_active' => fake()->boolean(90),
            'project_type' => fake()->randomElement(['New', 'Corporate', 'Takeover', 'Sale']),
            'start_date' => fake()->dateTimeBetween('-3 years', '-1 month')->format('Y-m-d'),
            'expected_opening_date' => fake()->dateTimeBetween('now', '+10 months')->format('Y-m-d'),
        ];
    }
}
