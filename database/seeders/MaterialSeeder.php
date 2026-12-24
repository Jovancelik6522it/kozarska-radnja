<?php

namespace Database\Seeders;

use App\Models\Material;
use Illuminate\Database\Seeder;

class MaterialSeeder extends Seeder
{
    public function run()
    {
        // vrsta, boja, cena po dm2, zaliha u dm2
        $materials = [
            ['Goveđa koža', 'braon', 120, 500],
            ['Goveđa koža', 'crna', 120, 400],
            ['Jagnjeća koža', 'bordo', 180, 150],
        ];

        foreach ($materials as [$name, $color, $price, $stock]) {
            Material::firstOrCreate(['name' => $name, 'color' => $color], [
                'price_per_dm2' => $price,
                'stock_dm2' => $stock,
                'is_available' => true,
            ]);
        }
    }
}
