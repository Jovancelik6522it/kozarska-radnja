<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Material;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    private function podaci(): array
    {
        $category = Category::create(['name' => 'Novčanici']);

        return [
            'user' => User::factory()->create(),
            'product' => Product::create([
                'category_id' => $category->id,
                'name' => 'Klasičan novčanik',
                'base_price' => 2500,
                'consumption_factor' => 2.5,
                'is_available' => true,
            ]),
            'material' => Material::create([
                'name' => 'Goveđa koža',
                'color' => 'braon',
                'price_per_dm2' => 120,
                'stock_dm2' => 100,
                'is_available' => true,
            ]),
        ];
    }

    // UC01 (referentni): porudžbina se čuva sa tačnom cenom
    public function test_kupac_moze_da_poruci_proizvod_po_meri()
    {
        $p = $this->podaci();

        $response = $this->actingAs($p['user'])->post(route('order.store'), [
            'product_id' => $p['product']->id,
            'material_id' => $p['material']->id,
            'length_cm' => 20,
            'width_cm' => 10,
            'note' => 'Inicijali J.K.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('orders', [
            'user_id' => $p['user']->id,
            'consumption_dm2' => 5,
            'price' => 3100,
            'status' => 'na_cekanju',
        ]);
        $this->assertEquals(100, $p['material']->fresh()->stock_dm2);
    }

    // UC02: prihvatanje skida kožu sa zaliha
    public function test_prihvatanje_porudzbine_umanjuje_zalihe()
    {
        $p = $this->podaci();
        $order = Order::create([
            'user_id' => $p['user']->id,
            'product_id' => $p['product']->id,
            'material_id' => $p['material']->id,
            'length_cm' => 20,
            'width_cm' => 10,
            'consumption_dm2' => 5,
            'price' => 3100,
            'status' => 'na_cekanju',
        ]);

        $this->patch(route('order.accept', $order->id))->assertRedirect();

        $this->assertEquals('prihvacena', $order->fresh()->status);
        $this->assertEquals(95, $p['material']->fresh()->stock_dm2);
    }

    // REST API: GET vraća kolekciju proizvoda u JSON formatu
    public function test_api_vraca_listu_proizvoda()
    {
        $this->podaci();

        $this->getJson('/api/product')
            ->assertStatus(200)
            ->assertJsonFragment(['name' => 'Klasičan novčanik']);
    }
}
