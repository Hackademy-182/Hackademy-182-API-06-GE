<?php

namespace App\Http\Controllers;

use App\Services\JikanClient;
use Illuminate\Support\Facades\Cache;

class AnimeController extends Controller
{
    public function index(JikanClient $j)
    {
        $top = Cache::remember('top_anime', 600, fn () => ($j->get('/top/anime', ['limit' => 12, 'sfw' => true])['data'] ?? [])
        );

        $genres = Cache::remember('anime_genres', 3600, fn () => ($j->get('/genres/anime')['data'] ?? [])
        );

        return view('anime.index', compact('top', 'genres'));
    }

    public function search(JikanClient $j)
    {
        $q = request('q');
        $genre = request('genre');
        $params = array_filter(['q' => $q, 'genres' => $genre, 'limit' => 12, 'sfw' => true]);
        $res = $j->get('/anime', $params);
        $anime = $res['data'] ?? [];

        return view('anime.search', compact('anime', 'q', 'genre'));

        $key = 'anime_search_'.md5(json_encode($params));

        $anime = Cache::remember($key, 600, fn () => ($j->get('/anime', $params)['data'] ?? [])
        );

        $genres = Cache::remember('anime_genres', 3600, fn () => ($j->get('/genres/anime')['data'] ?? [])
        );

        return view('anime.search', compact('anime', 'genres', 'q', 'genre'));
    }
}
