<h1>Risultati</h1>
<div class="row g-3">
    @foreach ($anime as $a)
        <div class="col-6 col-md-3">
            <a href="{{ route('anime.show', $a['mal_id']) }}" class="text-decoration-none">
                <div class="card h-100"><img class="card-img-top" src="{{ $a['images']['jpg']['image_url'] ?? '' }}">
                    <div class="card-body">
                        <div class="fw-bold">{{ $a['title'] }}</div>
                    </div>
                </div>
            </a>
        </div>
    @endforeach
</div>
