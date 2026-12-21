@extends('layouts.app')

@section('title', 'Početna - Kožarska radnja')

@section('content')
<div class="p-4 p-md-5 mb-4 rounded-3 text-white shadow-sm" style="background: linear-gradient(135deg, #3b2314 0%, #6f4225 100%);">
    <div class="row align-items-center g-4">
        <div class="col-lg-8">
            <span class="badge bg-warning text-dark mb-2">Ručni rad po meri</span>
            <h1 class="display-5 fw-bold">Kožarska radnja</h1>
            <p class="lead mb-4 text-white-75">
                Izrada novčanika, kaiševa i torbi od prirodne kože po vašim dimenzijama.
                Izaberite model, vrstu i boju kože, unesite dimenzije i pratite izradu porudžbine.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('order.create') }}" class="btn btn-warning btn-lg fw-semibold">
                    <i class="bi bi-plus-circle me-1"></i>Poruči proizvod po meri
                </a>
                <a href="{{ route('product.index') }}" class="btn btn-outline-light btn-lg">
                    <i class="bi bi-bag me-1"></i>Pregled ponude
                </a>
            </div>
        </div>
        <div class="col-lg-4 text-center d-none d-lg-block">
            <i class="bi bi-scissors" style="font-size: 6rem; color: #c89b6e;"></i>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6 col-lg-3">
        <div class="card h-100">
            <div class="card-body d-flex flex-column">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="bi bi-tags fs-4 text-warning"></i>
                    <h5 class="card-title mb-0">Kategorije</h5>
                </div>
                <p class="card-text text-muted small flex-grow-1">
                    Vrste proizvoda u radnji (novčanici, kaiševi, torbe) i njihovi opisi.
                </p>
                <a href="{{ route('category.index') }}" class="btn btn-outline-leather btn-sm mt-2">
                    Otvori kategorije <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-3">
        <div class="card h-100">
            <div class="card-body d-flex flex-column">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="bi bi-bag fs-4 text-warning"></i>
                    <h5 class="card-title mb-0">Proizvodi</h5>
                </div>
                <p class="card-text text-muted small flex-grow-1">
                    Katalog proizvoda koji se izrađuju po meri sa osnovnom cenom i faktorom potrošnje.
                </p>
                <a href="{{ route('product.index') }}" class="btn btn-outline-leather btn-sm mt-2">
                    Otvori proizvode <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-3">
        <div class="card h-100">
            <div class="card-body d-flex flex-column">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="bi bi-layers fs-4 text-warning"></i>
                    <h5 class="card-title mb-0">Materijali (Koža)</h5>
                </div>
                <p class="card-text text-muted small flex-grow-1">
                    Pregled dostupne kože na zalihama po vrsti, boji, ceni i količini u dm&sup2;.
                </p>
                <a href="{{ route('material.index') }}" class="btn btn-outline-leather btn-sm mt-2">
                    Otvori materijale <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-3">
        <div class="card h-100">
            <div class="card-body d-flex flex-column">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="bi bi-receipt fs-4 text-warning"></i>
                    <h5 class="card-title mb-0">Porudžbine</h5>
                </div>
                <p class="card-text text-muted small flex-grow-1">
                    Praćenje statusa porudžbina i majstorska obrada (prihvatanje, izrada, preuzimanje).
                </p>
                <a href="{{ route('order.index') }}" class="btn btn-outline-leather btn-sm mt-2">
                    Otvori porudžbine <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
