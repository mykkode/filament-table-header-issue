<?php

namespace Database\Seeders;

use App\Models\Tag;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        Tag::create([
            'category' => 'lifestyle',
            'title' => 'Food',
        ]);
        Tag::create([
            'category' => 'lifestyle',
            'title' => 'Health',
        ]);
        Tag::create([
            'category' => 'lifestyle',
            'title' => 'Workout',
        ]);

        Tag::create([
            'category' => 'news',
            'title' => 'Politics',
        ]);
        Tag::create([
            'category' => 'news',
            'title' => 'World',
        ]);
        Tag::create([
            'category' => 'news',
            'title' => 'Crashes',
        ]);


        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}
