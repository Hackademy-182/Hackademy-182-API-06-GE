@extends('layouts.app')

@section('title', 'Anime')

@section('content')

    {{-- TITOLO DINAMICO --}}
    <h1 class="mb-3 text-capitalize">Lista: {{ $tab }}</h1>

    {{-- CAROUSEL (primi 5 items) --}}
    @if (count($items))
        <div id="c" class="carousel slide mb-4" data-bs-ride="carousel">
            <div class="carousel-inner">
                @foreach (array_slice($items, 0, 5) as $i => $a)
                    <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">
                        <img class="d-block w-100" style="height:320px;object-fit:cover"
                            src="{{ $a['images']['jpg']['large_image_url'] ?? '' }}">
                        <div class="carousel-caption text-start">
                            <h5>{{ $a['title'] }}</h5>
                        </div>
                    </div>
                @endforeach
            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#c" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#c" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>
    @endif

    {{-- GRID CARD --}}
    <div class="row g-3">
        @foreach ($items as $a)
            <div class="col-6 col-md-3">
                <a class="text-decoration-none" href="{{ route('anime.show', $a['mal_id']) }}">
                    <div class="card h-100" data-reveal>
                        <img class="card-img-top" src="{{ $a['images']['jpg']['image_url'] ?? '' }}">
                        <div class="card-body">
                            <div class="fw-bold">{{ $a['title'] }}</div>
                            <small>⭐ {{ $a['score'] ?? '-' }}</small>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

@endsection
