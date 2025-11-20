<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Community;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create the Default Admin/Test User (ID 1)
        if (!User::where('id', 1)->exists()) {
            User::factory()->create([
                'id' => 1,
                'name' => 'Civic Citizen',
                'email' => 'citizen@civic.com',
                'password' => bcrypt('password'), // Password is 'password'
            ]);
        }

        // 2. Seed Key Communities
        $communities = [
            [
                'name' => 'Kingston & St. Andrew',
                'slug' => 'kingston',
                'description' => 'Local government updates for the capital.',
                'icon' => 'ri-building-2-line'
            ],
            [
                'name' => 'Education & Youth',
                'slug' => 'education',
                'description' => 'Schools, scholarships, and youth policy.',
                'icon' => 'ri-book-open-line'
            ],
            [
                'name' => 'Public Safety',
                'slug' => 'safety',
                'description' => 'Police reports, SOE updates, and emergency info.',
                'icon' => 'ri-shield-star-line'
            ],
            [
                'name' => 'Infrastructure',
                'slug' => 'infrastructure',
                'description' => 'Roads, water, and utilities reporting.',
                'icon' => 'ri-road-map-line'
            ],
        ];

        foreach ($communities as $data) {
            Community::updateOrCreate(['slug' => $data['slug']], $data);
        }
    }
}