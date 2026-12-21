@extends('layouts.app')

@section('title', 'Porudžbine - Kožarska radnja')

@section('content')
@php
    $statusMap = [
        'na_cekanju' => ['label' => 'Na čekanju', 'class' => 'bg-warning text-dark'],
        'prihvacena' => ['label' => 'Prihvaćena', 'class' => 'bg-info text-dark'],
        'u_izradi'   => ['label' => 'U izradi', 'class' => 'bg-primary'],
        'spremna'    => ['label' => 'Spremna', 'class' => 'bg-success'],
        'preuzeta'   => ['label' => 'Preuzeta', 'class' => 'bg-secondary'],
        'odbijena'   => ['label' => 'Odbijena', 'class' => 'bg-danger'],
        'otkazana'   => ['label' => 'Otkazana', 'class' => 'bg-dark'],
    ];
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 mb-1">Porudžbine</h1>
        <p class="text-muted mb-0">Pregled i praćenje porudžbina proizvoda po meri.</p>
    </div>
    <a href="{{ route('order.create') }}" class="btn btn-leather">
        <i class="bi bi-plus-lg me-1"></i>Nova porudžbina
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        @if ($orders->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="bi bi-receipt fs-1 d-block mb-2"></i>
                <p class="mb-3">Trenutno nema evidentiranih porudžbina.</p>
                <a href="{{ route('order.create') }}" class="btn btn-outline-leather btn-sm">Kreiraj prvu porudžbinu</a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Kupac</th>
                            <th>Proizvod</th>
                            <th>Koža</th>
                            <th>Dimenzije</th>
                            <th class="text-end">Potrošnja</th>
                            <th class="text-end">Cena</th>
                            <th class="text-center">Status</th>
                            <th>Datum</th>
                            <th class="text-end">Akcije</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            @php($badge = $statusMap[$order->status] ?? ['label' => $order->status, 'class' => 'bg-secondary'])
                            <tr>
                                <td class="text-muted">#{{ $order->id }}</td>
                                <td>{{ optional($order->user)->name ?? 'Kupac #' . $order->user_id }}</td>
                                <td class="fw-semibold">{{ optional($order->product)->name ?? '—' }}</td>
                                <td>
                                    @if ($order->material)
                                        {{ $order->material->name }} <span class="text-muted small">({{ $order->material->color }})</span>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="text-nowrap">{{ $order->length_cm }} &times; {{ $order->width_cm }} cm</td>
                                <td class="text-end text-nowrap">{{ number_format($order->consumption_dm2, 2, ',', '.') }} dm&sup2;</td>
                                <td class="text-end fw-semibold text-nowrap">{{ number_format($order->price, 2, ',', '.') }} RSD</td>
                                <td class="text-center">
                                    <span class="badge {{ $badge['class'] }}">{{ $badge['label'] }}</span>
                                </td>
                                <td class="text-muted small text-nowrap">{{ optional($order->created_at)->format('d.m.Y. H:i') ?: '—' }}</td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('order.show', $order) }}" class="btn btn-sm btn-outline-secondary" title="Detalji">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    @if ($order->status === 'na_cekanju')
                                        <a href="{{ route('order.edit', $order) }}" class="btn btn-sm btn-outline-primary" title="Izmeni">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    @endif
                                    @if (in_array($order->status, ['odbijena', 'otkazana']))
                                        <form action="{{ route('order.destroy', $order) }}" method="POST" class="d-inline" onsubmit="return confirm('Da li ste sigurni da želite da obrišete ovu porudžbinu?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Obriši">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @endif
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
