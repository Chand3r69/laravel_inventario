<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Electrónicos', 'description' => 'Dispositivos electrónicos, gadgets y accesorios tecnológicos.'],
            ['name' => 'Ropa y Accesorios', 'description' => 'Prendas de vestir, calzado y accesorios de moda.'],
            ['name' => 'Hogar', 'description' => 'Artículos para el hogar, decoración y muebles.'],
            ['name' => 'Oficina', 'description' => 'Suministros y muebles de oficina.'],
            ['name' => 'Alimentos y Bebidas', 'description' => 'Productos alimenticios y bebidas.'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
