@extends('layouts.app')

@section('title', 'Top Anime')

@section('sidebar')
    <div class="glass p-2">Filtri (demo)</div>
@endsection

@section('content')
    <div id="c" class="carousel slide mb-4" data-bs-ride="carousel">
        <div class="carousel-inner">
            @foreach (array_slice($top ?? [], 0, 5) as $i => $a)
                <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">
                    <img class="d-block w-100" style="height:320px;object-fit:cover"
                        src="{{ $a['images']['jpg']['large_image_url'] ?? '' }}" alt="">
                    <div class="carousel-caption text-start">
                        <h5>{{ $a['title'] ?? '' }}</h5>
                    </div>
                </div>
            @endforeach
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#c" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Prev</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#c" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <form class="row g-2 mb-3" action="{{ route('anime.search') }}" method="GET">
        <div class="col-md-6">
            <input class="form-control" name="q" value="{{ request('q') }}" placeholder="Cerca nome...">
        </div>

        <div class="col-md-4">
            <select class="form-select" name="genre">
                <option value="">Tutti i generi</option>
                @foreach ($genres ?? [] as $g)
                    <option value="{{ $g['mal_id'] }}" {{ request('genre') == $g['mal_id'] ? 'selected' : '' }}>
                        {{ $g['name'] }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <button class="btn btn-info w-100" type="submit">Filtra</button>
        </div>
    </form>

    <h1 class="mb-2">Top Anime</h1>
    <p class="text-muted">Lista anime…</p>

    <div class="row g-3">
        @foreach ($top ?? [] as $a)
            <div class="col-6 col-md-3">
                <a class="text-decoration-none" href="{{ route('anime.show', $a['mal_id']) }}">
                    <div class="card h-100">
                        <img class="card-img-top" src="{{ $a['images']['jpg']['image_url'] ?? '' }}" alt="">
                        <div class="card-body">
                            <div class="fw-bold">{{ $a['title'] ?? '' }}</div>
                            <small>⭐ {{ $a['score'] ?? '-' }}</small>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach

    </div>
@endsection
