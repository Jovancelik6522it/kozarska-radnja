@extends('layouts.app')

@section('title', 'Kategorije - Kožarska radnja')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 mb-1">Kategorije proizvoda</h1>
        <p class="text-muted mb-0">Vrste kožnih proizvoda u ponudi (novčanici, kaiševi, torbe).</p>
    </div>
    <a href="{{ route('category.create') }}" class="btn btn-leather">
        <i class="bi bi-plus-lg me-1"></i>Nova kategorija
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        @if ($categories->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="bi bi-tags fs-1 d-block mb-2"></i>
                <p class="mb-3">Trenutno nema unetih kategorija.</p>
                <a href="{{ route('category.create') }}" class="btn btn-outline-leather btn-sm">Dodaj prvu kategoriju</a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Naziv</th>
                            <th>Opis</th>
                            <th class="text-end">Akcije</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categories as $category)
                            <tr>
                                <td class="text-muted">{{ $category->id }}</td>
                                <td class="fw-semibold">{{ $category->name }}</td>
                                <td class="text-muted">{{ \Illuminate\Support\Str::limit($category->description, 80) ?: '—' }}</td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('category.show', $category) }}" class="btn btn-sm btn-outline-secondary" title="Detalji">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('category.edit', $category) }}" class="btn btn-sm btn-outline-primary" title="Izmeni">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('category.destroy', $category) }}" method="POST" class="d-inline" onsubmit="return confirm('Da li ste sigurni da želite da obrišete ovu kategoriju?');">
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
