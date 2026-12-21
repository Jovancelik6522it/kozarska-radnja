@extends('layouts.app')

@section('title', 'Nova porudžbina po meri - Kožarska radnja')

@section('content')
@php
    $products = $products ?? \App\Models\Product::where('is_available', true)->get();
    $materials = $materials ?? \App\Models\Material::where('is_available', true)->get();
    $selectedProductId = old('product_id', request('product_id'));
@endphp

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h1 class="h3 mb-1">Poručivanje proizvoda po meri</h1>
                <p class="text-muted mb-0">Izaberite model, vrstu kože i unesite željene dimenzije.</p>
            </div>
            <a href="{{ route('order.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i>Sve porudžbine
            </a>
        </div>

        <div class="card">
            <div class="card-header card-header-leather">Parametri porudžbine</div>
            <div class="card-body">
                <form action="{{ url('/order/calculate') }}" method="GET">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="product_id" class="form-label">Proizvod <span class="text-danger">*</span></label>
                            <select class="form-select @error('product_id') is-invalid @enderror" id="product_id" name="product_id" required>
                                <option value="">Izaberite proizvod...</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}" {{ $selectedProductId == $product->id ? 'selected' : '' }}>
                                        {{ $product->name }} ({{ number_format($product->base_price, 2, ',', '.') }} RSD)
                                    </option>
                                @endforeach
                            </select>
                            @error('product_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="material_id" class="form-label">Vrsta i boja kože <span class="text-danger">*</span></label>
                            <select class="form-select @error('material_id') is-invalid @enderror" id="material_id" name="material_id" required>
                                <option value="">Izaberite kožu...</option>
                                @foreach ($materials as $material)
                                    <option value="{{ $material->id }}" {{ old('material_id') == $material->id ? 'selected' : '' }}>
                                        {{ $material->name }} &mdash; {{ $material->color }} ({{ number_format($material->price_per_dm2, 2, ',', '.') }} RSD/dm&sup2;, na stanju: {{ number_format($material->stock_dm2, 2, ',', '.') }} dm&sup2;)
                                    </option>
                                @endforeach
                            </select>
                            @error('material_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="length_cm" class="form-label">Dužina (cm) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" step="0.01" min="0.1" class="form-control @error('length_cm') is-invalid @enderror" id="length_cm" name="length_cm" value="{{ old('length_cm', request('length_cm')) }}" required placeholder="npr. 22.00">
                                <span class="input-group-text">cm</span>
                                @error('length_cm')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="width_cm" class="form-label">Širina (cm) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" step="0.01" min="0.1" class="form-control @error('width_cm') is-invalid @enderror" id="width_cm" name="width_cm" value="{{ old('width_cm', request('width_cm')) }}" required placeholder="npr. 10.00">
                                <span class="input-group-text">cm</span>
                                @error('width_cm')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-12">
                            <label for="note" class="form-label">Napomena za majstora</label>
                            <textarea class="form-control @error('note') is-invalid @enderror" id="note" name="note" rows="3" placeholder="Dodatni zahtevi: boja konca, gravura, raspored pregrada...">{{ old('note', request('note')) }}</textarea>
                            @error('note')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('product.index') }}" class="btn btn-outline-secondary">Otkaži</a>
                        <button type="submit" class="btn btn-leather">
                            <i class="bi bi-calculator me-1"></i>Izračunaj potrošnju i cenu
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
