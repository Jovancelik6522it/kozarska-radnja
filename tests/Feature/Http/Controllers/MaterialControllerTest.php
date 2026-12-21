<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Material;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use JMac\Testing\Traits\AdditionalAssertions;
use Tests\TestCase;

/**
 * @see \App\Http\Controllers\MaterialController
 */
class MaterialControllerTest extends TestCase
{
    use AdditionalAssertions, RefreshDatabase, WithFaker;

    /**
     * @test
     */
    public function index_displays_view()
    {
        $materials = Material::factory()->count(3)->create();

        $response = $this->get(route('material.index'));

        $response->assertOk();
        $response->assertViewIs('material.index');
        $response->assertViewHas('materials');
    }


    /**
     * @test
     */
    public function create_displays_view()
    {
        $response = $this->get(route('material.create'));

        $response->assertOk();
        $response->assertViewIs('material.create');
    }


    /**
     * @test
     */
    public function store_uses_form_request_validation()
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\MaterialController::class,
            'store',
            \App\Http\Requests\MaterialStoreRequest::class
        );
    }

    /**
     * @test
     */
    public function store_saves_and_redirects()
    {
        $name = $this->faker->name;
        $color = $this->faker->word;
        $price_per_dm2 = $this->faker->randomFloat(/** decimal_attributes **/);
        $stock_dm2 = $this->faker->randomFloat(/** decimal_attributes **/);
        $is_available = $this->faker->boolean;

        $response = $this->post(route('material.store'), [
            'name' => $name,
            'color' => $color,
            'price_per_dm2' => $price_per_dm2,
            'stock_dm2' => $stock_dm2,
            'is_available' => $is_available,
        ]);

        $materials = Material::query()
            ->where('name', $name)
            ->where('color', $color)
            ->where('price_per_dm2', $price_per_dm2)
            ->where('stock_dm2', $stock_dm2)
            ->where('is_available', $is_available)
            ->get();
        $this->assertCount(1, $materials);
        $material = $materials->first();

        $response->assertRedirect(route('material.index'));
        $response->assertSessionHas('material.id', $material->id);
    }


    /**
     * @test
     */
    public function show_displays_view()
    {
        $material = Material::factory()->create();

        $response = $this->get(route('material.show', $material));

        $response->assertOk();
        $response->assertViewIs('material.show');
        $response->assertViewHas('material');
    }


    /**
     * @test
     */
    public function edit_displays_view()
    {
        $material = Material::factory()->create();

        $response = $this->get(route('material.edit', $material));

        $response->assertOk();
        $response->assertViewIs('material.edit');
        $response->assertViewHas('material');
    }


    /**
     * @test
     */
    public function update_uses_form_request_validation()
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\MaterialController::class,
            'update',
            \App\Http\Requests\MaterialUpdateRequest::class
        );
    }

    /**
     * @test
     */
    public function update_redirects()
    {
        $material = Material::factory()->create();
        $name = $this->faker->name;
        $color = $this->faker->word;
        $price_per_dm2 = $this->faker->randomFloat(/** decimal_attributes **/);
        $stock_dm2 = $this->faker->randomFloat(/** decimal_attributes **/);
        $is_available = $this->faker->boolean;

        $response = $this->put(route('material.update', $material), [
            'name' => $name,
            'color' => $color,
            'price_per_dm2' => $price_per_dm2,
            'stock_dm2' => $stock_dm2,
            'is_available' => $is_available,
        ]);

        $material->refresh();

        $response->assertRedirect(route('material.index'));
        $response->assertSessionHas('material.id', $material->id);

        $this->assertEquals($name, $material->name);
        $this->assertEquals($color, $material->color);
        $this->assertEquals($price_per_dm2, $material->price_per_dm2);
        $this->assertEquals($stock_dm2, $material->stock_dm2);
        $this->assertEquals($is_available, $material->is_available);
    }


    /**
     * @test
     */
    public function destroy_deletes_and_redirects()
    {
        $material = Material::factory()->create();

        $response = $this->delete(route('material.destroy', $material));

        $response->assertRedirect(route('material.index'));

        $this->assertSoftDeleted($material);
    }
}
