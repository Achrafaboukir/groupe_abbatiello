<?php

namespace Database\Seeders;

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
        User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'first_name' => 'Admin',
                'last_name' => 'User',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'locale' => 'fr',
                'is_active' => true,
                'hired_at' => now()->toDateString(),
            ],
        );

        User::factory(10)->create([
            'role' => fake()->randomElement(['admin', 'franchise', 'manager', 'employe']),
            'hired_at' => now()->subDays(fake()->numberBetween(1, 900))->toDateString(),
        ]);
    }
}
