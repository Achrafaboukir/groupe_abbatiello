<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Store;
use Illuminate\Database\Seeder;

class StoreSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Brand::query()->each(function (Brand $brand): void {
            Store::factory(fake()->numberBetween(2, 4))->create([
                'brand_id' => $brand->id,
            ]);
        });
    }
}
