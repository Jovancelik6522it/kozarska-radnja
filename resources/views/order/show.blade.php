@extends('layouts.app')

@section('title', 'Porudžbina #' . $order->id . ' - Kožarska radnja')

@section('content')
@php
    $statusMap = [
        'na_cekanju' => ['label' => 'Na čekanju', 'class' => 'bg-warning text-dark'],
        'prihvacena' => ['label' => 'Prihvaćena', 'class' => 'bg-info text-dark'],
        'u_izradi'   => ['label' => 'U izradi', 'class' => 'bg-primary'],
        'spremna'    => ['label' => 'Spremna za preuzimanje', 'class' => 'bg-success'],
        'preuzeta'   => ['label' => 'Preuzeta', 'class' => 'bg-secondary'],
        'odbijena'   => ['label' => 'Odbijena', 'class' => 'bg-danger'],
        'otkazana'   => ['label' => 'Otkazana', 'class' => 'bg-dark'],
    ];
    $badge = $statusMap[$order->status] ?? ['label' => $order->status, 'class' => 'bg-secondary'];

    $history = [
        'Kreirana porudžbina' => $order->created_at,
        'Prihvaćena' => $order->accepted_at,
        'Započeta izrada' => $order->started_at,
        'Završena izrada (Spremna)' => $order->finished_at,
        'Preuzeta' => $order->picked_up_at,
        'Odbijena' => $order->rejected_at,
        'Otkazana' => $order->cancelled_at,
    ];
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <h1 class="h3 mb-0">Porudžbina #{{ $order->id }}</h1>
            <span class="badge {{ $badge['class'] }}">{{ $badge['label'] }}</span>
        </div>
        <span class="text-muted small">Kreirana: {{ optional($order->created_at)->format('d.m.Y. H:i') ?: '—' }}</span>
    </div>
    <div class="d-flex flex-wrap gap-2">
        @if ($order->status === 'na_cekanju')
            <a href="{{ route('order.edit', $order) }}" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-pencil me-1"></i>Izmeni porudžbinu
            </a>
        @endif
        <a href="{{ route('order.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Sve porudžbine
        </a>
    </div>
</div>

@error('status')
    <div class="alert alert-danger mb-4" role="alert">{{ $message }}</div>
@enderror

@if ($order->status === 'odbijena' && $order->rejection_reason)
    <div class="alert alert-danger d-flex align-items-start gap-2 mb-4" role="alert">
        <i class="bi bi-x-circle-fill fs-5"></i>
        <div>
            <div class="fw-bold">Porudžbina je odbijena</div>
            <div>Razlog: {{ $order->rejection_reason }}</div>
        </div>
    </div>
@endif

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card mb-4">
            <div class="card-header card-header-leather">Detalji porudžbine</div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4 text-muted">Kupac</dt>
                    <dd class="col-sm-8">{{ optional($order->user)->name ?? 'Kupac #' . $order->user_id }}</dd>

                    <dt class="col-sm-4 text-muted">Proizvod</dt>
                    <dd class="col-sm-8 fw-semibold">{{ optional($order->product)->name ?? '—' }}</dd>

                    <dt class="col-sm-4 text-muted">Izabrana koža</dt>
                    <dd class="col-sm-8">
                        @if ($order->material)
                            {{ $order->material->name }} &mdash; {{ $order->material->color }}
                            <div class="small text-muted">
                                Trenutne zalihe: <strong>{{ number_format($order->material->stock_dm2, 2, ',', '.') }} dm&sup2;</strong>
                            </div>
                        @else
                            —
                        @endif
                    </dd>

                    <dt class="col-sm-4 text-muted">Dimenzije</dt>
                    <dd class="col-sm-8">{{ $order->length_cm }} cm &times; {{ $order->width_cm }} cm</dd>

                    <dt class="col-sm-4 text-muted">Potrošnja kože</dt>
                    <dd class="col-sm-8">{{ number_format($order->consumption_dm2, 2, ',', '.') }} dm&sup2;</dd>

                    <dt class="col-sm-4 text-muted">Ukupna cena</dt>
                    <dd class="col-sm-8 fw-bold fs-5">{{ number_format($order->price, 2, ',', '.') }} RSD</dd>

                    <dt class="col-sm-4 text-muted">Napomena</dt>
                    <dd class="col-sm-8">{{ $order->note ?: 'Nema napomene.' }}</dd>
                </dl>
            </div>
        </div>

        <div class="card">
            <div class="card-header card-header-leather">Istorija statusa</div>
            <div class="card-body">
                <ul class="list-group list-group-flush small">
                    @foreach ($history as $label => $date)
                        @if ($date)
                            <li class="list-group-item d-flex justify-content-between px-0">
                                <span>{{ $label }}</span>
                                <span class="text-muted">{{ \Carbon\Carbon::parse($date)->format('d.m.Y. H:i') }}</span>
                            </li>
                        @endif
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card mb-4">
            <div class="card-header card-header-leather">Akcije radionice (Majstor)</div>
            <div class="card-body d-grid gap-2">
                @if ($order->status === 'na_cekanju')
                    <form action="{{ route('order.accept', $order->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-success w-100">
                            <i class="bi bi-check-circle me-1"></i>Prihvati porudžbinu
                        </button>
                    </form>

                    <hr class="my-2">

                    <form action="{{ route('order.reject', $order->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="mb-2">
                            <label for="rejection_reason" class="form-label small fw-semibold">Razlog odbijanja <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-sm @error('rejection_reason') is-invalid @enderror" id="rejection_reason" name="rejection_reason" value="{{ old('rejection_reason') }}" maxlength="255" required placeholder="Unesite razlog odbijanja...">
                            @error('rejection_reason')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-outline-danger w-100 btn-sm">
                            <i class="bi bi-x-circle me-1"></i>Odbij porudžbinu
                        </button>
                    </form>
                @elseif ($order->status === 'prihvacena')
                    <form action="{{ route('order.start', $order->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-play-circle me-1"></i>Započni izradu
                        </button>
                    </form>
                @elseif ($order->status === 'u_izradi')
                    <form action="{{ route('order.finish', $order->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-success w-100">
                            <i class="bi bi-check2-all me-1"></i>Završi izradu (Spremna)
                        </button>
                    </form>
                @elseif ($order->status === 'spremna')
                    <form action="{{ route('order.picked-up', $order->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-leather w-100">
                            <i class="bi bi-bag-check me-1"></i>Označi kao preuzeto
                        </button>
                    </form>
                @else
                    <p class="text-muted small mb-0">Nema dostupnih majstorskih akcija za trenutni status porudžbine.</p>
                @endif
            </div>
        </div>

        @if (in_array($order->status, ['na_cekanju', 'odbijena', 'otkazana']))
            <div class="card">
                <div class="card-header card-header-leather">Akcije kupca / upravljanje</div>
                <div class="card-body d-grid gap-2">
                    @if ($order->status === 'na_cekanju')
                        <form action="{{ route('order.cancel', $order->id) }}" method="POST" onsubmit="return confirm('Da li ste sigurni da želite da otkažete ovu porudžbinu?');">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-outline-warning text-dark w-100">
                                <i class="bi bi-slash-circle me-1"></i>Otkaži porudžbinu
                            </button>
                        </form>
                    @else
                        <form action="{{ route('order.destroy', $order) }}" method="POST" onsubmit="return confirm('Da li ste sigurni da želite da trajno obrišete ovu porudžbinu?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger w-100">
                                <i class="bi bi-trash me-1"></i>Obriši porudžbinu
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>
@endsection