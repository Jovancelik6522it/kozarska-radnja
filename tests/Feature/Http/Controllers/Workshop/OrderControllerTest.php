<?php

namespace Tests\Feature\Http\Controllers\Workshop;

use App\Events\OrderAccepted;
use App\Events\OrderCancelled;
use App\Events\OrderCreated;
use App\Events\OrderPickedUp;
use App\Events\OrderReady;
use App\Events\OrderRejected;
use App\Models\Material;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Event;
use JMac\Testing\Traits\AdditionalAssertions;
use Tests\TestCase;

/**
 * @see \App\Http\Controllers\Workshop\OrderController
 */
class OrderControllerTest extends TestCase
{
    use AdditionalAssertions, RefreshDatabase, WithFaker;

    /**
     * @test
     */
    public function accept_redirects()
    {
        $order = Order::factory()->create();

        Event::fake();

        $response = $this->get(route('order.accept'));

        $order->refresh();

        $response->assertRedirect(route('orders.show', [$order]));

        Event::assertDispatched(OrderAccepted::class, function ($event) use ($order) {
            return $event->order->is($order);
        });
    }


    /**
     * @test
     */
    public function reject_uses_form_request_validation()
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\Workshop\OrderController::class,
            'reject',
            \App\Http\Requests\Workshop\OrderRejectRequest::class
        );
    }

    /**
     * @test
     */
    public function reject_redirects()
    {
        $rejection_reason = $this->faker->word;
        $order = Order::factory()->create();

        Event::fake();

        $response = $this->get(route('order.reject'), [
            'rejection_reason' => $rejection_reason,
        ]);

        $order->refresh();

        $response->assertRedirect(route('orders.show', [$order]));

        $this->assertEquals($rejection_reason, $order->rejection_reason);

        Event::assertDispatched(OrderRejected::class, function ($event) use ($order) {
            return $event->order->is($order);
        });
    }


    /**
     * @test
     */
    public function start_redirects()
    {
        $order = Order::factory()->create();

        $response = $this->get(route('order.start'));

        $order->refresh();

        $response->assertRedirect(route('orders.show', [$order]));
    }


    /**
     * @test
     */
    public function finish_redirects()
    {
        $order = Order::factory()->create();

        Event::fake();

        $response = $this->get(route('order.finish'));

        $order->refresh();

        $response->assertRedirect(route('orders.show', [$order]));

        Event::assertDispatched(OrderReady::class, function ($event) use ($order) {
            return $event->order->is($order);
        });
    }


    /**
     * @test
     */
    public function markPickedUp_redirects()
    {
        $order = Order::factory()->create();

        Event::fake();

        $response = $this->get(route('order.markPickedUp'));

        $order->refresh();

        $response->assertRedirect(route('orders.show', [$order]));

        Event::assertDispatched(OrderPickedUp::class, function ($event) use ($order) {
            return $event->order->is($order);
        });
    }
}
