<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

Category::insert([
    [
        'name' => 'Makanan',
        'slug' => 'makanan',
        'is_active' => true
    ],
    [
        'name' => 'Teknologi',
        'slug' => 'teknologi',
        'is_active' => true
    ],
    [
        'name' => 'Olahraga',
        'slug' => 'olahraga',
        'is_active' => true
    ],
    [
        'name' => 'Game',
        'slug' => 'game',
        'is_active' => true
    ],
    [
        'name' => 'Sejarah',
        'slug' => 'sejarah',
        'is_active' => true
    ],
    [
        'name' => 'Inspiratif',
        'slug' => 'inspiratif',
        'is_active' => true
    ],
]);

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => bcrypt('password')
            ]
        );
    }
}
