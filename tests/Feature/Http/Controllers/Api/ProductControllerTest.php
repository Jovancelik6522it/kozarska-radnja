<?php

namespace Tests\Feature\Http\Controllers\Api;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use JMac\Testing\Traits\AdditionalAssertions;
use Tests\TestCase;

/**
 * @see \App\Http\Controllers\Api\ProductController
 */
class ProductControllerTest extends TestCase
{
    use AdditionalAssertions, RefreshDatabase, WithFaker;

    /**
     * @test
     */
    public function index_behaves_as_expected()
    {
        $products = Product::factory()->count(3)->create();

        $response = $this->get(route('product.index'));

        $response->assertOk();
        $response->assertJsonStructure([]);
    }


    /**
     * @test
     */
    public function store_uses_form_request_validation()
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\Api\ProductController::class,
            'store',
            \App\Http\Requests\Api\ProductStoreRequest::class
        );
    }

    /**
     * @test
     */
    public function store_saves()
    {
        $category = Category::factory()->create();
        $name = $this->faker->name;
        $base_price = $this->faker->randomFloat(/** decimal_attributes **/);
        $consumption_factor = $this->faker->randomFloat(/** decimal_attributes **/);
        $is_available = $this->faker->boolean;

        $response = $this->post(route('product.store'), [
            'category_id' => $category->id,
            'name' => $name,
            'base_price' => $base_price,
            'consumption_factor' => $consumption_factor,
            'is_available' => $is_available,
        ]);

        $products = Product::query()
            ->where('category_id', $category->id)
            ->where('name', $name)
            ->where('base_price', $base_price)
            ->where('consumption_factor', $consumption_factor)
            ->where('is_available', $is_available)
            ->get();
        $this->assertCount(1, $products);
        $product = $products->first();

        $response->assertCreated();
        $response->assertJsonStructure([]);
    }


    /**
     * @test
     */
    public function show_behaves_as_expected()
    {
        $product = Product::factory()->create();

        $response = $this->get(route('product.show', $product));

        $response->assertOk();
        $response->assertJsonStructure([]);
    }


    /**
     * @test
     */
    public function update_uses_form_request_validation()
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\Api\ProductController::class,
            'update',
            \App\Http\Requests\Api\ProductUpdateRequest::class
        );
    }

    /**
     * @test
     */
    public function update_behaves_as_expected()
    {
        $product = Product::factory()->create();
        $category = Category::factory()->create();
        $name = $this->faker->name;
        $base_price = $this->faker->randomFloat(/** decimal_attributes **/);
        $consumption_factor = $this->faker->randomFloat(/** decimal_attributes **/);
        $is_available = $this->faker->boolean;

        $response = $this->put(route('product.update', $product), [
            'category_id' => $category->id,
            'name' => $name,
            'base_price' => $base_price,
            'consumption_factor' => $consumption_factor,
            'is_available' => $is_available,
        ]);

        $product->refresh();

        $response->assertOk();
        $response->assertJsonStructure([]);

        $this->assertEquals($category->id, $product->category_id);
        $this->assertEquals($name, $product->name);
        $this->assertEquals($base_price, $product->base_price);
        $this->assertEquals($consumption_factor, $product->consumption_factor);
        $this->assertEquals($is_available, $product->is_available);
    }


    /**
     * @test
     */
    public function destroy_deletes_and_responds_with()
    {
        $product = Product::factory()->create();

        $response = $this->delete(route('product.destroy', $product));

        $response->assertNoContent();

        $this->assertSoftDeleted($product);
    }
}
