@extends('layouts.app')

@section('title', $material->name . ' - Materijal')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h1 class="h3 mb-1">{{ $material->name }} &mdash; {{ $material->color }}</h1>
                <span class="text-muted small">Materijal #{{ $material->id }}</span>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('material.edit', $material) }}" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-pencil me-1"></i>Izmeni
                </a>
                <a href="{{ route('material.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>Svi materijali
                </a>
            </div>
        </div>

        <div class="card">
            <div class="card-header card-header-leather d-flex justify-content-between align-items-center">
                <span>Detalji materijala</span>
                @if ($material->is_available)
                    <span class="badge bg-success">Dostupno</span>
                @else
                    <span class="badge bg-danger">Nedostupno</span>
                @endif
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4 text-muted">Vrsta kože</dt>
                    <dd class="col-sm-8 fw-semibold">{{ $material->name }}</dd>

                    <dt class="col-sm-4 text-muted">Boja</dt>
                    <dd class="col-sm-8">{{ $material->color }}</dd>

                    <dt class="col-sm-4 text-muted">Cena po dm&sup2;</dt>
                    <dd class="col-sm-8 fw-bold">{{ number_format($material->price_per_dm2, 2, ',', '.') }} RSD</dd>

                    <dt class="col-sm-4 text-muted">Trenutne zalihe</dt>
                    <dd class="col-sm-8">
                        <span class="fw-semibold {{ $material->stock_dm2 <= 0 ? 'text-danger' : 'text-success' }}">
                            {{ number_format($material->stock_dm2, 2, ',', '.') }} dm&sup2;
                        </span>
                    </dd>

                    <dt class="col-sm-4 text-muted">Status</dt>
                    <dd class="col-sm-8">{{ $material->is_available ? 'Dostupan u ponudi' : 'Trenutno nedostupan' }}</dd>
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection
