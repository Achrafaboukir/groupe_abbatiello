<?php

namespace Database\Factories;

use App\Models\Brand;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Brand>
 */
class BrandFactory extends Factory
{
    protected $model = Brand::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->company();

        return [
            'name' => $name,
            'tag' => Str::upper(Str::slug($name, '_')),
            'design_config' => [
                'button_radius' => (string) fake()->randomElement(['4px', '6px', '8px']),
            ],
            'links' => [
                'website' => fake()->url(),
            ],
            'sms_phone_number' => fake()->phoneNumber(),
            'email_from_address' => fake()->safeEmail(),
            'email_from_name' => fake()->name(),
        ];
    }
}
