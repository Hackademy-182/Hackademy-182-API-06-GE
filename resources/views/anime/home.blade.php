@extends('layouts.app') @section('title', 'Anime Home')
@section('content')
    <div class="glass glow p-4" data-reveal>
        <h1 class="m-0">Anime Home</h1>
        <p class="muted mb-0">Top, ricerca e dettagli con Jikan API.</p>
    </div>
    <div class="row g-3 mt-3">
        <div class="col-md-6"><a class="btn btn-info w-100" href="{{ route('anime.index') }}">Vai ai Top</a></div>
        <div class="col-md-6"><a class="btn btn-outline-light w-100"
                href="{{ route('anime.search', ['q' => 'naruto']) }}">Prova ricerca</a></div>
    </div>
@endsection
