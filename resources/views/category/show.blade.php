@extends('layouts.app')

@section('title', $category->name . ' - Kategorija')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h1 class="h3 mb-1">{{ $category->name }}</h1>
                <span class="text-muted small">Kategorija #{{ $category->id }}</span>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('category.edit', $category) }}" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-pencil me-1"></i>Izmeni
                </a>
                <a href="{{ route('category.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>Sve kategorije
                </a>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header card-header-leather">Detalji kategorije</div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-3 text-muted">Naziv</dt>
                    <dd class="col-sm-9 fw-semibold">{{ $category->name }}</dd>

                    <dt class="col-sm-3 text-muted">Opis</dt>
                    <dd class="col-sm-9">{{ $category->description ?: 'Nema opisa.' }}</dd>

                    <dt class="col-sm-3 text-muted">Kreirano</dt>
                    <dd class="col-sm-9">{{ optional($category->created_at)->format('d.m.Y. H:i') ?: '—' }}</dd>
                </dl>
            </div>
        </div>

        @if ($category->relationLoaded('products') || $category->products()->exists())
            <div class="card">
                <div class="card-header card-header-leather">Proizvodi u ovoj kategoriji</div>
                <div class="list-group list-group-flush">
                    @foreach ($category->products as $product)
                        <a href="{{ route('product.show', $product) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            <span>{{ $product->name }}</span>
                            <span class="badge bg-secondary">{{ number_format($product->base_price, 2, ',', '.') }} RSD</span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
