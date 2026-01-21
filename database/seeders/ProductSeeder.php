<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\App;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $brand = \App\Models\Brand::create(['name'=>'Apple']);

        $category = \App\Models\Category::create(['name' => 'Celulares']);
        
        $product = \App\Models\Product::create([
            'name' => 'iPhone 15',
            'description' => 'El último teléfono de Apple',
            'price' => 1200,
            'stock' => 50,
            'urlfoto' => 'iphone15.jpg',
            'brand_id' => $brand->id
        ]);

        $product->categories()->attach($category->id);
    }
}
