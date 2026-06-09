<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'PHP',
                'slug' => 'php',
                'icon' => '🐘',
                'color' => '#777BB4',
                'is_active' => true,
            ],
            [
                'name' => 'Laravel',
                'slug' => 'laravel',
                'icon' => '🔴',
                'color' => '#FF2D20',
                'is_active' => true,
            ],
            [
                'name' => 'Vue.js',
                'slug' => 'vuejs',
                'icon' => '💚',
                'color' => '#42B883',
                'is_active' => true,
            ],
            [
                'name' => 'JavaScript',
                'slug' => 'javascript',
                'icon' => '💛',
                'color' => '#F7DF1E',
                'is_active' => true,
            ],
            [
                'name' => 'React',
                'slug' => 'react',
                'icon' => '⚛️',
                'color' => '#61DAFB',
                'is_active' => true,
            ],
            [
                'name' => 'Node.js',
                'slug' => 'nodejs',
                'icon' => '🟢',
                'color' => '#339933',
                'is_active' => true,
            ],
            [
                'name' => 'Python',
                'slug' => 'python',
                'icon' => '🐍',
                'color' => '#3776AB',
                'is_active' => true,
            ],
            [
                'name' => 'DevOps',
                'slug' => 'devops',
                'icon' => '⚙️',
                'color' => '#FF6C37',
                'is_active' => true,
            ],
            [
                'name' => 'Mobile',
                'slug' => 'mobile',
                'icon' => '📱',
                'color' => '#007AFF',
                'is_active' => true,
            ],
            [
                'name' => 'Full Stack',
                'slug' => 'fullstack',
                'icon' => '🚀',
                'color' => '#6366F1',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}