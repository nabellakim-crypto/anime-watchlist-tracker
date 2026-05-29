<?php

namespace Database\Seeders;

use App\Models\Anime;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'Test User', 'password' => bcrypt('password')]
        );

        Anime::factory()->count(12)->create();

        $user->preferences()->create([
            'favorite_genres' => ['Action', 'Adventure', 'Fantasy'],
        ]);
    }
}
