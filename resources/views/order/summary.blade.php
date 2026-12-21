@extends('layouts.app')

@section('title', 'Pregled i obračun porudžbine - Kožarska radnja')

@section('content')
@php
    $product = $product ?? \App\Models\Product::find(request('product_id'));
    $material = $material ?? \App\Models\Material::find(request('material_id'));
    $lengthCm = (float) ($length_cm ?? request('length_cm', 0));
    $widthCm = (float) ($width_cm ?? request('width_cm', 0));
    $note = $note ?? request('note');

    $calculatedConsumption = $consumption_dm2 ?? ($product ? (($lengthCm * $widthCm) / 100) * (float) $product->consumption_factor : 0);
    $calculatedPrice = $price ?? (($product ? (float) $product->base_price : 0) + $calculatedConsumption * ($material ? (float) $material->price_per_dm2 : 0));
    $hasEnoughStock = $hasStock ?? ($material ? (float) $material->stock_dm2 >= $calculatedConsumption : false);
@endphp

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h1 class="h3 mb-1">Pregled i obračun porudžbine</h1>
                <p class="text-muted mb-0">Proverite obračunatu potrošnju kože, cenu i dostupnost pre potvrde.</p>
            </div>
            <a href="{{ route('order.create', request()->only(['product_id', 'material_id', 'length_cm', 'width_cm', 'note'])) }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i>Izmeni podatke
            </a>
        </div>

        @if (!$hasEnoughStock)
            <div class="alert alert-danger d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                <div>
                    <strong>Nedovoljno kože na zalihama!</strong>
                    Potrebno je {{ number_format($calculatedConsumption, 2, ',', '.') }} dm&sup2;, a trenutno je dostupno {{ $material ? number_format($material->stock_dm2, 2, ',', '.') : '0,00' }} dm&sup2;.
                </div>
            </div>
        @endif

        <div class="card mb-4">
            <div class="card-header card-header-leather">Specifikacija porudžbine</div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4 text-muted">Proizvod</dt>
                    <dd class="col-sm-8 fw-semibold">{{ optional($product)->name ?? '—' }}</dd>

                    <dt class="col-sm-4 text-muted">Koža (materijal)</dt>
                    <dd class="col-sm-8">
                        @if ($material)
                            {{ $material->name }} &mdash; {{ $material->color }}
                            <span class="text-muted small">(na stanju: {{ number_format($material->stock_dm2, 2, ',', '.') }} dm&sup2;)</span>
                        @else
                            —
                        @endif
                    </dd>

                    <dt class="col-sm-4 text-muted">Dimenzije</dt>
                    <dd class="col-sm-8">{{ number_format($lengthCm, 2, ',', '.') }} cm &times; {{ number_format($widthCm, 2, ',', '.') }} cm</dd>

                    <dt class="col-sm-4 text-muted">Obračunata potrošnja</dt>
                    <dd class="col-sm-8 fw-semibold">{{ number_format($calculatedConsumption, 2, ',', '.') }} dm&sup2;</dd>

                    <dt class="col-sm-4 text-muted">Ukupna cena</dt>
                    <dd class="col-sm-8 fw-bold fs-4 text-success">{{ number_format($calculatedPrice, 2, ',', '.') }} RSD</dd>

                    <dt class="col-sm-4 text-muted">Napomena</dt>
                    <dd class="col-sm-8">{{ $note ?: 'Nema napomene.' }}</dd>
                </dl>
            </div>
        </div>

        <form action="{{ route('order.store') }}" method="POST" class="d-flex justify-content-end gap-2">
            @csrf
            <input type="hidden" name="product_id" value="{{ optional($product)->id }}">
            <input type="hidden" name="material_id" value="{{ optional($material)->id }}">
            <input type="hidden" name="length_cm" value="{{ $lengthCm }}">
            <input type="hidden" name="width_cm" value="{{ $widthCm }}">
            <input type="hidden" name="note" value="{{ $note }}">

            <a href="{{ route('order.create', request()->only(['product_id', 'material_id', 'length_cm', 'width_cm', 'note'])) }}" class="btn btn-outline-secondary">
                Nazad na izmenu
            </a>
            <button type="submit" class="btn btn-leather" {{ !$hasEnoughStock ? 'disabled' : '' }}>
                <i class="bi bi-check-circle me-1"></i>Potvrdi porudžbinu
            </button>
        </form>
    </div>
</div>
@endsection
