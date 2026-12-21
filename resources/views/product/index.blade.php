@extends('layouts.app')

@section('title', 'Proizvodi - Kožarska radnja')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 mb-1">Proizvodi po meri</h1>
        <p class="text-muted mb-0">Izaberite model za poručivanje po vašim dimenzijama ili upravljajte ponudom.</p>
    </div>
    <a href="{{ route('product.create') }}" class="btn btn-leather">
        <i class="bi bi-plus-lg me-1"></i>Novi proizvod
    </a>
</div>

@if ($products->isEmpty())
    <div class="card">
        <div class="card-body text-center py-5 text-muted">
            <i class="bi bi-bag fs-1 d-block mb-2"></i>
            <p class="mb-3">Trenutno nema proizvoda u ponudi.</p>
            <a href="{{ route('product.create') }}" class="btn btn-outline-leather btn-sm">Dodaj prvi proizvod</a>
        </div>
    </div>
@else
    <div class="row g-4">
        @foreach ($products as $product)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 d-flex flex-column">
                    @if ($product->image)
                        <img src="{{ $product->image }}" class="card-img-top object-fit-cover" alt="{{ $product->name }}" style="height: 200px;">
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center text-muted" style="height: 200px;">
                            <i class="bi bi-bag fs-1 opacity-50"></i>
                        </div>
                    @endif

                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <span class="badge bg-secondary-subtle text-secondary-emphasis">
                                {{ optional($product->category)->name ?? 'Bez kategorije' }}
                            </span>
                            @if ($product->is_available)
                                <span class="badge bg-success">Dostupan</span>
                            @else
                                <span class="badge bg-danger">Nedostupan</span>
                            @endif
                        </div>

                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="card-text text-muted small flex-grow-1">
                            {{ \Illuminate\Support\Str::limit($product->description, 100) ?: 'Izrada od prirodne kože po meri kupca.' }}
                        </p>

                        <div class="border-top pt-3 mt-2">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <div class="small text-muted">Osnovna cena</div>
                                    <div class="fw-bold fs-5">{{ number_format($product->base_price, 2, ',', '.') }} RSD</div>
                                </div>
                                <div class="text-end">
                                    <div class="small text-muted">Koeficijent</div>
                                    <div class="fw-semibold">{{ number_format($product->consumption_factor, 2, ',', '.') }}x</div>
                                </div>
                            </div>

                            <div class="d-flex flex-wrap gap-2">
                                @if ($product->is_available)
                                    <a href="{{ route('order.create', ['product_id' => $product->id]) }}" class="btn btn-leather btn-sm flex-grow-1">
                                        <i class="bi bi-rulers me-1"></i>Poruči
                                    </a>
                                @endif
                                <a href="{{ route('product.show', $product) }}" class="btn btn-outline-secondary btn-sm" title="Detalji">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('product.edit', $product) }}" class="btn btn-outline-primary btn-sm" title="Izmeni">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('product.destroy', $product) }}" method="POST" class="d-inline" onsubmit="return confirm('Da li ste sigurni da želite da obrišete ovaj proizvod?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm" title="Obriši">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
