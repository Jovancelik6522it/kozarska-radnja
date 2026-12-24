<?php

namespace App\Http\Controllers;

use App\Events\OrderCancelled;
use App\Events\OrderCreated;
use App\Http\Requests\OrderCalculateRequest;
use App\Http\Requests\OrderStoreRequest;
use App\Http\Requests\OrderUpdateRequest;
use App\Models\Material;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\OrderPriceCalculator;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    // UC01: formular za porudžbinu
    public function create(Request $request)
    {
        return view('order.create');
    }

    // UC01: pregled potrošnje i cene pre potvrde
    public function calculate(OrderCalculateRequest $request)
    {
        return view('order.summary');
    }

    // UC01: čuvanje porudžbine
    public function store(OrderStoreRequest $request)
    {
        $order = new Order($request->validated());

        // PRIVREMENO: probni kupac dok ne dodamo prijavu
        $order->user_id = auth()->id()
            ?? User::where('email', 'kupac@example.com')->firstOrFail()->id;

        $this->applyCalculation($order, route('order.create'));
        $order->save();

        event(new OrderCreated($order));

        $request->session()->flash('order.id', $order->id);

        return redirect()->route('order.show', $order);
    }

    // UC03: spisak porudžbina
    public function index(Request $request)
    {
        $orders = Order::all();

        return view('order.index', compact('orders'));
    }

    // UC03: detalji porudžbine
    public function show(Request $request, Order $order)
    {
        return view('order.show', compact('order'));
    }

    public function edit(Request $request, Order $order)
    {
        return view('order.edit', compact('order'));
    }

    // izmena je moguća samo dok je porudžbina na čekanju
    public function update(OrderUpdateRequest $request, Order $order)
    {
        if ($order->status !== 'na_cekanju') {
            return redirect()->route('order.show', $order)
                ->withErrors(['status' => 'Porudžbina više ne može da se menja.']);
        }

        $order->fill($request->validated());
        $this->applyCalculation($order, route('order.edit', $order));
        $order->save();

        $request->session()->flash('order.id', $order->id);

        return redirect()->route('order.show', $order);
    }

    // UC03: otkazivanje, samo dok je porudžbina na čekanju
    public function cancel(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        if ($order->status !== 'na_cekanju') {
            return redirect()->route('order.show', $order)
                ->withErrors(['status' => 'Porudžbina više ne može da se otkaže.']);
        }

        $order->status = 'otkazana';
        $order->cancelled_at = now();
        $order->save();

        event(new OrderCancelled($order));

        return redirect()->route('order.show', $order);
    }

    public function destroy(Request $request, Order $order)
    {
        $order->delete();

        return redirect()->route('order.index');
    }

    // računa potrošnju i cenu i proverava zalihe
    private function applyCalculation(Order $order, string $formUrl): void
    {
        $calculator = new OrderPriceCalculator();
        $product = Product::findOrFail($order->product_id);
        $material = Material::findOrFail($order->material_id);

        $consumption = $calculator->consumption($order->length_cm, $order->width_cm, $product->consumption_factor);

        if (! $calculator->hasEnoughStock($material->stock_dm2, $consumption)) {
            throw ValidationException::withMessages([
                'material_id' => 'Nema dovoljno izabrane kože na zalihama.',
            ])->redirectTo($formUrl);
        }

        $order->consumption_dm2 = round($consumption, 2);
        $order->price = $calculator->price($product->base_price, $consumption, $material->price_per_dm2);
    }
}
