<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::count() < 3
            ? User::factory()->count(3)->create()
            : User::take(3)->get();

        $posts = [
            'Just discovered Laravel - where has this been all my life?',
            'Building something cool with Laravel',
            "Laravel's Eloquent ORM is awesome",
            "Laravel's Blade templating engine is awesome",
            'Deployed my first Laravel app to Laravel Cloud',
        ];

        foreach ($posts as $message) {
            $users->random()->post()->create([
                'message' => $message,
                'created_at' => now()->subMinutes(rand(5, 1440)),
            ]);
        }
    }
}
