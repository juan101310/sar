<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::all();

        if ($categories->isEmpty()) {
            return;
        }

        $products = [
            [
                'name' => 'Laptop HP Pavilion',
                'description' => 'Laptop de alto rendimiento para trabajo y gaming',
                'price' => 899.99,
                'stock' => 15,
                'category_id' => $categories->where('name', 'Electrónicos')->first()->id,
                'is_active' => true,
            ],
            [
                'name' => 'Camiseta Básica',
                'description' => 'Camiseta de algodón 100%',
                'price' => 19.99,
                'stock' => 50,
                'category_id' => $categories->where('name', 'Ropa')->first()->id,
                'is_active' => true,
            ],
            [
                'name' => 'Sofá Moderno',
                'description' => 'Sofá elegante para sala de estar',
                'price' => 599.99,
                'stock' => 8,
                'category_id' => $categories->where('name', 'Hogar')->first()->id,
                'is_active' => true,
            ],
            [
                'name' => 'Balón de Fútbol',
                'description' => 'Balón oficial de fútbol profesional',
                'price' => 45.99,
                'stock' => 25,
                'category_id' => $categories->where('name', 'Deportes')->first()->id,
                'is_active' => true,
            ],
            [
                'name' => 'Laravel: El Framework',
                'description' => 'Guía completa de Laravel para desarrolladores',
                'price' => 29.99,
                'stock' => 30,
                'category_id' => $categories->where('name', 'Libros')->first()->id,
                'is_active' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
} 