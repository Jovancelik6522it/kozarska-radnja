@extends('layouts.app')

@section('title', 'Izmena porudžbine #' . $order->id . ' - Kožarska radnja')

@section('content')
@php
    $products = $products ?? \App\Models\Product::where('is_available', true)->get();
    $materials = $materials ?? \App\Models\Material::where('is_available', true)->get();
@endphp

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h3 mb-0">Izmena porudžbine #{{ $order->id }}</h1>
            <a href="{{ route('order.show', $order) }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i>Nazad na detalje
            </a>
        </div>

        @if ($order->status !== 'na_cekanju')
            <div class="alert alert-warning">
                <i class="bi bi-exclamation-triangle me-1"></i>
                Izmena porudžbine je moguća samo dok je u statusu <strong>Na čekanju</strong>.
            </div>
        @endif

        <div class="card">
            <div class="card-header card-header-leather">Izmena parametara porudžbine</div>
            <div class="card-body">
                <form action="{{ route('order.update', $order) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="product_id" class="form-label">Proizvod <span class="text-danger">*</span></label>
                            <select class="form-select @error('product_id') is-invalid @enderror" id="product_id" name="product_id" required>
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}" {{ old('product_id', $order->product_id) == $product->id ? 'selected' : '' }}>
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
                                @foreach ($materials as $material)
                                    <option value="{{ $material->id }}" {{ old('material_id', $order->material_id) == $material->id ? 'selected' : '' }}>
                                        {{ $material->name }} &mdash; {{ $material->color }} ({{ number_format($material->price_per_dm2, 2, ',', '.') }} RSD/dm&sup2;)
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
                                <input type="number" step="0.01" min="0.1" class="form-control @error('length_cm') is-invalid @enderror" id="length_cm" name="length_cm" value="{{ old('length_cm', $order->length_cm) }}" required>
                                <span class="input-group-text">cm</span>
                                @error('length_cm')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="width_cm" class="form-label">Širina (cm) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" step="0.01" min="0.1" class="form-control @error('width_cm') is-invalid @enderror" id="width_cm" name="width_cm" value="{{ old('width_cm', $order->width_cm) }}" required>
                                <span class="input-group-text">cm</span>
                                @error('width_cm')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-12">
                            <label for="note" class="form-label">Napomena</label>
                            <textarea class="form-control @error('note') is-invalid @enderror" id="note" name="note" rows="3">{{ old('note', $order->note) }}</textarea>
                            @error('note')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('order.show', $order) }}" class="btn btn-outline-secondary">Otkaži</a>
                        <button type="submit" class="btn btn-leather" {{ $order->status !== 'na_cekanju' ? 'disabled' : '' }}>
                            <i class="bi bi-check-lg me-1"></i>Sačuvaj izmene
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
