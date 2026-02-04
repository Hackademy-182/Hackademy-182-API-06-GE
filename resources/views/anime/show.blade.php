@extends('layouts.app')
@section('title', 'Dettaglio Anime')
@section('content')
    <h1>
        Dettaglio</h1>
    <p>Info anime…</p>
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
