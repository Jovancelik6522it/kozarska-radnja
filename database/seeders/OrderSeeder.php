<?php

namespace Database\Seeders;

use App\Models\Material;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // probna porudžbina: novčanik 20 x 10 cm, braon koža, 3.100 RSD
        Order::firstOrCreate(['note' => 'Inicijali J.K. na unutrasnjoj strani'], [
            'user_id' => User::where('email', 'kupac@example.com')->firstOrFail()->id,
            'product_id' => Product::where('name', 'Klasičan novčanik')->firstOrFail()->id,
            'material_id' => Material::where('name', 'Goveđa koža')->where('color', 'braon')->firstOrFail()->id,
            'length_cm' => 20,
            'width_cm' => 10,
            'consumption_dm2' => 5,
            'price' => 3100,
            'status' => 'na_cekanju',
        ]);
    }
}
