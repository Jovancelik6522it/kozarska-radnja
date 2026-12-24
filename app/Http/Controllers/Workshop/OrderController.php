<?php

namespace App\Http\Controllers\Workshop;

use App\Events\OrderAccepted;
use App\Events\OrderPickedUp;
use App\Events\OrderReady;
use App\Events\OrderRejected;
use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    // UC-02, koraci 5-6: prihvatanje i umanjenje zaliha
    public function accept($id)
    {
        $order = $this->changeStatus($id, 'na_cekanju', 'prihvacena', 'accepted_at', function ($order) {
            $material = Material::lockForUpdate()->findOrFail($order->material_id);

            if ($material->stock_dm2 < $order->consumption_dm2) {
                $this->fail($order, 'Nema dovoljno kože na zalihama.');
            }

            $material->decrement('stock_dm2', $order->consumption_dm2);
        });

        event(new OrderAccepted($order));

        return redirect()->route('order.show', $order);
    }

    // UC-02, 5a i 5b: odbijanje uz obavezan razlog
    public function reject(Request $request, $id)
    {
        $data = $request->validate(['rejection_reason' => 'required|string|max:255']);

        $order = $this->changeStatus($id, 'na_cekanju', 'odbijena', 'rejected_at', function ($order) use ($data) {
            $order->rejection_reason = $data['rejection_reason'];
        });

        event(new OrderRejected($order));

        return redirect()->route('order.show', $order);
    }

    // UC-02, korak 7: početak izrade
    public function start($id)
    {
        $order = $this->changeStatus($id, 'prihvacena', 'u_izradi', 'started_at');

        return redirect()->route('order.show', $order);
    }

    // UC-02, korak 8: kraj izrade
    public function finish($id)
    {
        $order = $this->changeStatus($id, 'u_izradi', 'spremna', 'finished_at');

        event(new OrderReady($order));

        return redirect()->route('order.show', $order);
    }

    // UC-02, korak 9: preuzimanje
    public function markPickedUp($id)
    {
        $order = $this->changeStatus($id, 'spremna', 'preuzeta', 'picked_up_at');

        event(new OrderPickedUp($order));

        return redirect()->route('order.show', $order);
    }

    // menja status samo ako je porudžbina u očekivanom stanju
    private function changeStatus($id, string $from, string $to, string $dateColumn, ?callable $extra = null): Order
    {
        return DB::transaction(function () use ($id, $from, $to, $dateColumn, $extra) {
            $order = Order::lockForUpdate()->findOrFail($id);

            if ($order->status !== $from) {
                $this->fail($order, 'Ova promena statusa nije moguća.');
            }

            if ($extra) {
                $extra($order);
            }

            $order->status = $to;
            $order->{$dateColumn} = now();
            $order->save();

            return $order;
        });
    }

    private function fail(Order $order, string $message): void
    {
        throw ValidationException::withMessages(['status' => $message])
            ->redirectTo(route('order.show', $order));
    }
}
