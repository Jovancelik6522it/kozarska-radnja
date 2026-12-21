@extends('layouts.app')

@section('title', $product->name . ' - Kožarska radnja')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <span class="badge bg-secondary mb-1">{{ optional($product->category)->name ?? 'Bez kategorije' }}</span>
        <h1 class="h3 mb-0">{{ $product->name }}</h1>
    </div>
    <div class="d-flex gap-2">
        @if ($product->is_available)
            <a href="{{ route('order.create', ['product_id' => $product->id]) }}" class="btn btn-leather btn-sm">
                <i class="bi bi-rulers me-1"></i>Poruči po meri
            </a>
        @endif
        <a href="{{ route('product.edit', $product) }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-pencil me-1"></i>Izmeni
        </a>
        <a href="{{ route('product.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Svi proizvodi
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-5">
        <div class="card overflow-hidden">
            @if ($product->image)
                <img src="{{ $product->image }}" class="img-fluid w-100 object-fit-cover" alt="{{ $product->name }}" style="max-height: 360px;">
            @else
                <div class="bg-light d-flex flex-column align-items-center justify-content-center text-muted py-5" style="min-height: 280px;">
                    <i class="bi bi-bag fs-1 opacity-50 mb-2"></i>
                    <span class="small">Nema slike proizvoda</span>
                </div>
            @endif
        </div>
    </div>

    <div class="col-md-7">
        <div class="card h-100">
            <div class="card-header card-header-leather d-flex justify-content-between align-items-center">
                <span>Specifikacija proizvoda</span>
                @if ($product->is_available)
                    <span class="badge bg-success">Dostupan</span>
                @else
                    <span class="badge bg-danger">Nedostupan</span>
                @endif
            </div>
            <div class="card-body">
                <p class="text-muted">{{ $product->description ?: 'Nema dodatnog opisa za ovaj proizvod.' }}</p>

                <dl class="row mb-0 mt-3">
                    <dt class="col-sm-5 text-muted">Kategorija</dt>
                    <dd class="col-sm-7">{{ optional($product->category)->name ?? '—' }}</dd>

                    <dt class="col-sm-5 text-muted">Osnovna cena izrade</dt>
                    <dd class="col-sm-7 fw-bold fs-5">{{ number_format($product->base_price, 2, ',', '.') }} RSD</dd>

                    <dt class="col-sm-5 text-muted">Koeficijent potrošnje kože</dt>
                    <dd class="col-sm-7">{{ number_format($product->consumption_factor, 2, ',', '.') }}x</dd>

                    <dt class="col-sm-5 text-muted">Status</dt>
                    <dd class="col-sm-7">{{ $product->is_available ? 'Dostupan za poručivanje' : 'Trenutno nedostupan' }}</dd>
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection
