<?php

namespace Database\Factories;

use App\Models\Theme;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Theme>
 */
class ThemeFactory extends Factory
{
    protected $model = Theme::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(2, true),
            'font_family' => fake()->randomElement(['Inter', 'Poppins', 'Roboto', 'Montserrat']),
            'background_color' => fake()->hexColor(),
            'primary_color' => fake()->hexColor(),
            'secondary_color' => fake()->hexColor(),
            'text_color' => fake()->hexColor(),
        ];
    }
}
