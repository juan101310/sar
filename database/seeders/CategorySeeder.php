<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Electrónicos',
                'description' => 'Productos electrónicos y tecnología',
                'is_active' => true,
            ],
            [
                'name' => 'Ropa',
                'description' => 'Vestimenta y accesorios',
                'is_active' => true,
            ],
            [
                'name' => 'Hogar',
                'description' => 'Productos para el hogar',
                'is_active' => true,
            ],
            [
                'name' => 'Deportes',
                'description' => 'Artículos deportivos',
                'is_active' => true,
            ],
            [
                'name' => 'Libros',
                'description' => 'Libros y material educativo',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
} 