<?php

namespace Database\Seeders;

use App\Models\Theme;
use Illuminate\Database\Seeder;

class ThemeSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $themes = [
            [
                'name' => 'Classic Light',
                'font_family' => 'Inter',
                'background_color' => '#FFFFFF',
                'primary_color' => '#0F172A',
                'secondary_color' => '#334155',
                'text_color' => '#111827',
            ],
            [
                'name' => 'Classic Dark',
                'font_family' => 'Inter',
                'background_color' => '#0B1220',
                'primary_color' => '#60A5FA',
                'secondary_color' => '#94A3B8',
                'text_color' => '#E5E7EB',
            ],
            [
                'name' => 'Warm Orange',
                'font_family' => 'Poppins',
                'background_color' => '#FFF7ED',
                'primary_color' => '#EA580C',
                'secondary_color' => '#FDBA74',
                'text_color' => '#7C2D12',
            ],
        ];

        foreach ($themes as $theme) {
            Theme::query()->updateOrCreate(['name' => $theme['name']], $theme);
        }

        Theme::factory(3)->create();
    }
}
