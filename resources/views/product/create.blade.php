@extends('layouts.app')

@section('title', 'Novi proizvod - Kožarska radnja')

@section('content')
@php($categories = $categories ?? \App\Models\Category::all())

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h3 mb-0">Novi proizvod</h1>
            <a href="{{ route('product.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i>Nazad
            </a>
        </div>

        <div class="card">
            <div class="card-header card-header-leather">Podaci o proizvodu</div>
            <div class="card-body">
                <form action="{{ route('product.store') }}" method="POST">
                    @csrf

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="category_id" class="form-label">Kategorija <span class="text-danger">*</span></label>
                            <select class="form-select @error('category_id') is-invalid @enderror" id="category_id" name="category_id" required>
                                <option value="">Izaberite kategoriju...</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="name" class="form-label">Naziv proizvoda <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" maxlength="150" required placeholder="npr. Klasični muški novčanik">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="base_price" class="form-label">Osnovna cena izrade (RSD) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0" class="form-control @error('base_price') is-invalid @enderror" id="base_price" name="base_price" value="{{ old('base_price') }}" required>
                            @error('base_price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="consumption_factor" class="form-label">Koeficijent potrošnje <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0.1" class="form-control @error('consumption_factor') is-invalid @enderror" id="consumption_factor" name="consumption_factor" value="{{ old('consumption_factor', '1.00') }}" required>
                            <div class="form-text">Pokriva slojeve kože i otpad pri krojenju.</div>
                            @error('consumption_factor')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="image" class="form-label">Putanja / URL slike</label>
                            <input type="text" class="form-control @error('image') is-invalid @enderror" id="image" name="image" value="{{ old('image') }}" maxlength="255" placeholder="https://... ili /images/novcanik.jpg">
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="description" class="form-label">Opis</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4" placeholder="Detaljan opis modela, broja pregrada, načina šivenja...">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <input type="hidden" name="is_available" value="0">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" id="is_available" name="is_available" value="1" {{ old('is_available', '1') ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_available">Proizvod je dostupan za poručivanje</label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('product.index') }}" class="btn btn-outline-secondary">Otkaži</a>
                        <button type="submit" class="btn btn-leather">
                            <i class="bi bi-check-lg me-1"></i>Sačuvaj proizvod
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
