@extends('layouts.app')

@section('title', 'Izmena materijala - Kožarska radnja')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h3 mb-0">Izmena materijala</h1>
            <a href="{{ route('material.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i>Nazad
            </a>
        </div>

        <div class="card">
            <div class="card-header card-header-leather">Izmena: {{ $material->name }} ({{ $material->color }})</div>
            <div class="card-body">
                <form action="{{ route('material.update', $material) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Vrsta kože <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $material->name) }}" maxlength="100" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="color" class="form-label">Boja <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('color') is-invalid @enderror" id="color" name="color" value="{{ old('color', $material->color) }}" maxlength="50" required>
                            @error('color')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="price_per_dm2" class="form-label">Cena po dm&sup2; (RSD) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0" class="form-control @error('price_per_dm2') is-invalid @enderror" id="price_per_dm2" name="price_per_dm2" value="{{ old('price_per_dm2', $material->price_per_dm2) }}" required>
                            @error('price_per_dm2')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="stock_dm2" class="form-label">Količina na zalihama (dm&sup2;) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0" class="form-control @error('stock_dm2') is-invalid @enderror" id="stock_dm2" name="stock_dm2" value="{{ old('stock_dm2', $material->stock_dm2) }}" required>
                            @error('stock_dm2')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <input type="hidden" name="is_available" value="0">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" id="is_available" name="is_available" value="1" {{ old('is_available', $material->is_available) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_available">Materijal je dostupan za poručivanje</label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('material.show', $material) }}" class="btn btn-outline-secondary">Otkaži</a>
                        <button type="submit" class="btn btn-leather">
                            <i class="bi bi-check-lg me-1"></i>Sačuvaj izmene
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
