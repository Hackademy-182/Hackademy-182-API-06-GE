@extends('layouts.app')

@section('title', 'Anime Home')

@section('content')
    <h1>Risultati: "{{ $q }}"</h1>

    <a href="{{ route('anime.index') }}">← Torna</a>

    <form class="row g-2 my-3" action="{{ route('anime.search') }}" method="GET">
        <div class="col-md-10">
            <input class="form-control" name="q" value="{{ $q }}" placeholder="Cerca nome...">
        </div>
        <div class="col-md-2">
            <button class="btn btn-info w-100" type="submit">Cerca</button>
        </div>
    </form>

    <ul>
        @foreach ($items ?? [] as $a)
            <li>
                <a href="{{ route('anime.show', $a['mal_id']) }}">
                    {{ $a['title'] ?? 'Senza titolo' }}
                </a>
            </li>
        @endforeach
    </ul>

    @if (empty($items) || count($items) === 0)
        <p class="text-muted">Nessun risultato.</p>
    @endif
@endsection
