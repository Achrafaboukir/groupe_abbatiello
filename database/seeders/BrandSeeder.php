<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Theme;
use Illuminate\Database\Seeder;

class BrandSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $themeIds = Theme::query()->pluck('id');

        Brand::factory(8)
            ->state(fn (): array => [
                'theme_id' => $themeIds->isNotEmpty() ? $themeIds->random() : null,
            ])
            ->create();
    }
}
