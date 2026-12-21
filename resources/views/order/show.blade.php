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
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span>Kreirana porudžbina</span>
                        <span class="text-muted">{{ optional($order->created_at)->format('d.m.Y. H:i') ?: '—' }}</span>
                    </li>
                    @if ($order->accepted_at)
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span>Prihvaćena</span>
                            <span class="text-muted">{{ \Carbon\Carbon::parse($order->accepted_at)->format('d.m.Y. H:i') }}</span>
                        </li>
                    @endif
                    @if ($order->started_at)
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span>Započeta izrada</span>
                            <span class="text-muted">{{ \Carbon\Carbon::parse($order->started_at)->format('d.m.Y. H:i') }}</span>
                        </li>
                    @endif
                    @if ($order->finished_at)
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span>Završena izrada (Spremna)</span>
                            <span class="text-muted">{{ \Carbon\Carbon::parse($order->finished_at)->format('d.m.Y. H:i') }}</span>
                        </li>
                    @endif
                    @if ($order->picked_up_at)
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span>Preuzeta</span>
                            <span class="text-muted">{{ \Carbon\Carbon::parse($order->picked_up_at)->format('d.m.Y. H:i') }}</span>
                        </li>
                    @endif
                    @if ($order->rejected_at)
                        <li class="list-group-item d-flex justify-content-between px-0 text-danger">
                            <span>Odbijena</span>
                            <span>{{ \Carbon\Carbon::parse($order->rejected_at)->format('d.m.Y. H:i') }}</span>
                        </li>
                    @endif
                    @if ($order->cancelled_at)
                        <li class="list-group-item d-flex justify-content-between px-0 text-muted">
                            <span>Otkazana</span>
                            <span>{{ \Carbon\Carbon::parse($order->cancelled_at)->format('d.m.Y. H:i') }}</span>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card mb-4">
            <div class="card-header card-header-leather">Akcije radionice (Majstor)</div>
            <div class="card-body d-grid gap-2">
                @if ($order->status === 'na_cekanju')
                    <form action="{{ url('/order/accept') }}" method="GET">
                        <input type="hidden" name="id" value="{{ $order->id }}">
                        <button type="submit" class="btn btn-success w-100">
                            <i class="bi bi-check-circle me-1"></i>Prihvati porudžbinu
                        </button>
                    </form>

                    <hr class="my-2">

                    <form action="{{ url('/order/reject') }}" method="GET">
                        <input type="hidden" name="id" value="{{ $order->id }}">
                        <div class="mb-2">
                            <label for="rejection_reason" class="form-label small fw-semibold">Razlog odbijanja <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-sm @error('rejection_reason') is-invalid @enderror" id="rejection_reason" name="rejection_reason" maxlength="255" required placeholder="Unesite razlog odbijanja...">
                            @error('rejection_reason')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-outline-danger w-100 btn-sm">
                            <i class="bi bi-x-circle me-1"></i>Odbij porudžbinu
                        </button>
                    </form>
                @elseif ($order->status === 'prihvacena')
                    <form action="{{ url('/order/start') }}" method="GET">
                        <input type="hidden" name="id" value="{{ $order->id }}">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-play-circle me-1"></i>Započni izradu
                        </button>
                    </form>
                @elseif ($order->status === 'u_izradi')
                    <form action="{{ url('/order/finish') }}" method="GET">
                        <input type="hidden" name="id" value="{{ $order->id }}">
                        <button type="submit" class="btn btn-success w-100">
                            <i class="bi bi-check2-all me-1"></i>Završi izradu (Spremna)
                        </button>
                    </form>
                @elseif ($order->status === 'spremna')
                    <form action="{{ url('/order/mark-picked-up') }}" method="GET">
                        <input type="hidden" name="id" value="{{ $order->id }}">
                        <button type="submit" class="btn btn-leather w-100">
                            <i class="bi bi-bag-check me-1"></i>Označi kao preuzeto
                        </button>
                    </form>
                @else
                    <p class="text-muted small mb-0">Nema dostupnih majstorskih akcija za trenutni status porudžbine.</p>
                @endif
            </div>
        </div>

        @if ($order->status === 'na_cekanju' || in_array($order->status, ['odbijena', 'otkazana']))
            <div class="card">
                <div class="card-header card-header-leather">Akcije kupca / upravljanje</div>
                <div class="card-body d-grid gap-2">
                    @if ($order->status === 'na_cekanju')
                        <form action="{{ url('/order/cancel') }}" method="GET" onsubmit="return confirm('Da li ste sigurni da želite da otkažete ovu porudžbinu?');">
                            <input type="hidden" name="id" value="{{ $order->id }}">
                            <button type="submit" class="btn btn-outline-warning text-dark w-100">
                                <i class="bi bi-slash-circle me-1"></i>Otkaži porudžbinu
                            </button>
                        </form>
                    @endif

                    @if (in_array($order->status, ['odbijena', 'otkazana']))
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
