<?php

namespace Tests\Feature\Http\Controllers;

use App\Events\OrderCancelled;
use App\Events\OrderCreated;
use App\Models\Material;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Event;
use JMac\Testing\Traits\AdditionalAssertions;
use Tests\TestCase;

/**
 * @see \App\Http\Controllers\OrderController
 */
class OrderControllerTest extends TestCase
{
    use AdditionalAssertions, RefreshDatabase, WithFaker;

    /**
     * @test
     */
    public function create_displays_view()
    {
        $response = $this->get(route('order.create'));

        $response->assertOk();
        $response->assertViewIs('order.create');
    }


    /**
     * @test
     */
    public function calculate_uses_form_request_validation()
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\OrderController::class,
            'calculate',
            \App\Http\Requests\OrderCalculateRequest::class
        );
    }

    /**
     * @test
     */
    public function calculate_displays_view()
    {
        $product = Product::factory()->create();
        $material = Material::factory()->create();
        $length_cm = $this->faker->randomFloat(/** decimal_attributes **/);
        $width_cm = $this->faker->randomFloat(/** decimal_attributes **/);
        $note = $this->faker->text;

        $response = $this->get(route('order.calculate'), [
            'product_id' => $product->id,
            'material_id' => $material->id,
            'length_cm' => $length_cm,
            'width_cm' => $width_cm,
            'note' => $note,
        ]);

        $response->assertOk();
        $response->assertViewIs('order.summary');
    }


    /**
     * @test
     */
    public function store_uses_form_request_validation()
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\OrderController::class,
            'store',
            \App\Http\Requests\OrderStoreRequest::class
        );
    }

    /**
     * @test
     */
    public function store_saves_and_redirects()
    {
        $product = Product::factory()->create();
        $material = Material::factory()->create();
        $length_cm = $this->faker->randomFloat(/** decimal_attributes **/);
        $width_cm = $this->faker->randomFloat(/** decimal_attributes **/);
        $note = $this->faker->text;

        Event::fake();

        $response = $this->post(route('order.store'), [
            'product_id' => $product->id,
            'material_id' => $material->id,
            'length_cm' => $length_cm,
            'width_cm' => $width_cm,
            'note' => $note,
        ]);

        $orders = Order::query()
            ->where('product_id', $product->id)
            ->where('material_id', $material->id)
            ->where('length_cm', $length_cm)
            ->where('width_cm', $width_cm)
            ->where('note', $note)
            ->get();
        $this->assertCount(1, $orders);
        $order = $orders->first();

        $response->assertRedirect(route('orders.show', [$order]));
        $response->assertSessionHas('order.id', $order->id);

        Event::assertDispatched(OrderCreated::class, function ($event) use ($order) {
            return $event->order->is($order);
        });
    }


    /**
     * @test
     */
    public function index_displays_view()
    {
        $orders = Order::factory()->count(3)->create();

        $response = $this->get(route('order.index'));

        $response->assertOk();
        $response->assertViewIs('order.index');
        $response->assertViewHas('orders');
    }


    /**
     * @test
     */
    public function show_displays_view()
    {
        $order = Order::factory()->create();

        $response = $this->get(route('order.show', $order));

        $response->assertOk();
        $response->assertViewIs('order.show');
        $response->assertViewHas('order');
    }


    /**
     * @test
     */
    public function edit_displays_view()
    {
        $order = Order::factory()->create();

        $response = $this->get(route('order.edit', $order));

        $response->assertOk();
        $response->assertViewIs('order.edit');
        $response->assertViewHas('order');
    }


    /**
     * @test
     */
    public function update_uses_form_request_validation()
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\OrderController::class,
            'update',
            \App\Http\Requests\OrderUpdateRequest::class
        );
    }

    /**
     * @test
     */
    public function update_redirects()
    {
        $order = Order::factory()->create();
        $product = Product::factory()->create();
        $material = Material::factory()->create();
        $length_cm = $this->faker->randomFloat(/** decimal_attributes **/);
        $width_cm = $this->faker->randomFloat(/** decimal_attributes **/);
        $note = $this->faker->text;

        $response = $this->put(route('order.update', $order), [
            'product_id' => $product->id,
            'material_id' => $material->id,
            'length_cm' => $length_cm,
            'width_cm' => $width_cm,
            'note' => $note,
        ]);

        $order->refresh();

        $response->assertRedirect(route('orders.show', [$order]));
        $response->assertSessionHas('order.id', $order->id);

        $this->assertEquals($product->id, $order->product_id);
        $this->assertEquals($material->id, $order->material_id);
        $this->assertEquals($length_cm, $order->length_cm);
        $this->assertEquals($width_cm, $order->width_cm);
        $this->assertEquals($note, $order->note);
    }


    /**
     * @test
     */
    public function cancel_redirects()
    {
        $order = Order::factory()->create();

        Event::fake();

        $response = $this->get(route('order.cancel'));

        $order->refresh();

        $response->assertRedirect(route('orders.show', [$order]));

        Event::assertDispatched(OrderCancelled::class, function ($event) use ($order) {
            return $event->order->is($order);
        });
    }


    /**
     * @test
     */
    public function destroy_deletes_and_redirects()
    {
        $order = Order::factory()->create();

        $response = $this->delete(route('order.destroy', $order));

        $response->assertRedirect(route('orders.index'));

        $this->assertModelMissing($order);
    }
}
