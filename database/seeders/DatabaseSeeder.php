<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Skill;
use App\Models\Project;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat akun admin
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'AdminRusdi',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        // Membuat 4 kategori
        $categories = Category::factory()->count(4)->create();

        // Membuat 6 skill
        $skills = Skill::factory()->count(6)->create();

        // Membuat 20 project, masing-masing kategori mendapat 5 project
        foreach ($categories as $category) {
            Project::factory()
                ->count(5)
                ->hasAttached($skills, [], 'skills')
                ->create([
                    'category_id' => $category->id,
                ]);
        }
    }
}
