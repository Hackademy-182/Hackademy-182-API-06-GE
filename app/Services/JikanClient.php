<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class JikanClient
{
    private string $base = 'https://api.jikan.moe/v4';

    public function get(string $path, array $q = [])
    {
        $path = '/'.ltrim($path, '/');

        return Http::get($this->base.$path, $q)->throw()->json();
    }
}
