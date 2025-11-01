<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::create(['name' => 'Roupas', 'description' => 'Categoria de roupas']);
        Category::create(['name' => 'Calçados', 'description' => 'Categoria de calçados']);
        Category::create(['name' => 'Acessórios', 'description' => 'Categoria de acessórios']);
    }
}
