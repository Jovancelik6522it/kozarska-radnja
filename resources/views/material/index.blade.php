@extends('layouts.app')

@section('title', 'Materijali (Koža) - Kožarska radnja')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 mb-1">Materijali (Koža na zalihama)</h1>
        <p class="text-muted mb-0">Pregled vrsta i boja kože, cena po dm&sup2; i trenutnog stanja zaliha.</p>
    </div>
    <a href="{{ route('material.create') }}" class="btn btn-leather">
        <i class="bi bi-plus-lg me-1"></i>Novi materijal
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        @if ($materials->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="bi bi-layers fs-1 d-block mb-2"></i>
                <p class="mb-3">Trenutno nema unetih materijala.</p>
                <a href="{{ route('material.create') }}" class="btn btn-outline-leather btn-sm">Dodaj prvi materijal</a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Vrsta kože</th>
                            <th>Boja</th>
                            <th class="text-end">Cena / dm&sup2;</th>
                            <th class="text-end">Zalihe (dm&sup2;)</th>
                            <th class="text-center">Status</th>
                            <th class="text-end">Akcije</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($materials as $material)
                            <tr>
                                <td class="text-muted">{{ $material->id }}</td>
                                <td class="fw-semibold">{{ $material->name }}</td>
                                <td>{{ $material->color }}</td>
                                <td class="text-end">{{ number_format($material->price_per_dm2, 2, ',', '.') }} RSD</td>
                                <td class="text-end">
                                    <span class="fw-semibold {{ $material->stock_dm2 <= 0 ? 'text-danger' : '' }}">
                                        {{ number_format($material->stock_dm2, 2, ',', '.') }} dm&sup2;
                                    </span>
                                </td>
                                <td class="text-center">
                                    @if ($material->is_available)
                                        <span class="badge bg-success">Dostupno</span>
                                    @else
                                        <span class="badge bg-danger">Nedostupno</span>
                                    @endif
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('material.show', $material) }}" class="btn btn-sm btn-outline-secondary" title="Detalji">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('material.edit', $material) }}" class="btn btn-sm btn-outline-primary" title="Izmeni">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('material.destroy', $material) }}" method="POST" class="d-inline" onsubmit="return confirm('Da li ste sigurni da želite da obrišete ovaj materijal?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Obriši">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
