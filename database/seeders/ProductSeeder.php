<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run()
    {
        // kategorija, naziv, osnovna cena, koeficijent potrošnje
        $products = [
            ['Novčanici', 'Klasičan novčanik', 2500, 2.5],
            ['Kaiševi', 'Muški kaiš', 2000, 1.5],
            ['Torbe', 'Torba za rame', 8000, 4],
        ];

        foreach ($products as [$category, $name, $price, $factor]) {
            Product::firstOrCreate(['name' => $name], [
                'category_id' => Category::where('name', $category)->firstOrFail()->id,
                'base_price' => $price,
                'consumption_factor' => $factor,
                'is_available' => true,
            ]);
        }
    }
}
