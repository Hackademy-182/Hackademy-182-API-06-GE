<nav class="navbar navbar-expand-lg chaos-nav fixed-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('anime.home') }}">
            Anime<span class="brand-accent">Chaos</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav me-auto gap-lg-3 align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('anime.index') }}">Top</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link"
                        href="{{ route('anime.search', ['order_by' => 'start_date', 'sort' => 'desc']) }}">
                        Nuovi
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('anime.search', ['status' => 'upcoming']) }}">
                        In arrivo
                    </a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        Generi
                    </a>

                    <ul class="dropdown-menu dropdown-menu-dark genres-menu">
                        @foreach ($genres ?? [] as $g)
                            <li>
                                <a class="dropdown-item" href="{{ route('anime.search', ['genre' => $g['mal_id']]) }}">
                                    {{ $g['name'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </li>
            </ul>

            <form class="d-flex ms-lg-3 search-glass" action="{{ route('anime.search') }}" method="GET">
                <input class="form-control search-input" name="q" value="{{ request('q') }}"
                    placeholder="Cerca anime...">
                <button class="btn btn-info search-btn" type="submit">Vai</button>
            </form>
        </div>
    </div>
</nav>
