<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $roupas = Category::where('name', 'Roupas')->first();
        $calcados = Category::where('name', 'Calçados')->first();
        $acessorios = Category::where('name', 'Acessórios')->first();

        Product::create(['name' => 'Camiseta', 'price' => 59.90, 'stock' => 20, 'category_id' => $roupas->id]);
        Product::create(['name' => 'Tênis', 'price' => 249.90, 'stock' => 15, 'category_id' => $calcados->id]);
        Product::create(['name' => 'Boné', 'price' => 39.90, 'stock' => 10, 'category_id' => $acessorios->id]);
    }
}
