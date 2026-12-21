<?php

namespace App\Http\Controllers\Workshop;

use App\Events\OrderAccepted;
use App\Events\OrderCancelled;
use App\Events\OrderCreated;
use App\Events\OrderPickedUp;
use App\Events\OrderReady;
use App\Events\OrderRejected;
use App\Http\Controllers\Controller;
use App\Http\Requests\OrderCalculateRequest;
use App\Http\Requests\OrderStoreRequest;
use App\Http\Requests\OrderUpdateRequest;
use App\Http\Requests\Workshop\OrderRejectRequest;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function accept(Request $request)
    {
        $order = Order::find($id);

        $order->update([]);

        event(new OrderAccepted($order));

        return redirect()->route('orders.show', [$order]);
    }

    /**
     * @param \App\Http\Requests\Workshop\OrderRejectRequest $request
     * @return \Illuminate\Http\Response
     */
    public function reject(OrderRejectRequest $request)
    {
        $order = Order::find($id);

        $order->update($request->validated());

        event(new OrderRejected($order));

        return redirect()->route('orders.show', [$order]);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function start(Request $request)
    {
        $order = Order::find($id);

        $order->update([]);

        return redirect()->route('orders.show', [$order]);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function finish(Request $request)
    {
        $order = Order::find($id);

        $order->update([]);

        event(new OrderReady($order));

        return redirect()->route('orders.show', [$order]);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function markPickedUp(Request $request)
    {
        $order = Order::find($id);

        $order->update([]);

        event(new OrderPickedUp($order));

        return redirect()->route('orders.show', [$order]);
    }
}
