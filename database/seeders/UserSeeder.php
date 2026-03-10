<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Store;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $brand = Brand::query()->inRandomOrder()->first();
        $store = $brand
            ? Store::query()->where('brand_id', $brand->id)->inRandomOrder()->first()
            : null;

        User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'brand_id' => $brand?->id,
                'store_id' => $store?->id,
                'first_name' => 'Admin',
                'last_name' => 'User',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'locale' => 'fr',
                'is_active' => true,
                'hired_at' => now()->toDateString(),
            ],
        );

        User::factory(20)
            ->state(function (): array {
                $selectedBrand = Brand::query()->inRandomOrder()->first();
                $selectedStore = $selectedBrand
                    ? Store::query()->where('brand_id', $selectedBrand->id)->inRandomOrder()->first()
                    : null;

                return [
                    'brand_id' => $selectedBrand?->id,
                    'store_id' => $selectedStore?->id,
                    'role' => fake()->randomElement(['admin', 'franchise', 'manager', 'employe']),
                    'hired_at' => now()->subDays(fake()->numberBetween(1, 900))->toDateString(),
                ];
            })
            ->create();
    }
}
