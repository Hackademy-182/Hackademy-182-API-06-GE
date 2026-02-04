    <?php

use App\Http\Controllers\AnimeController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('anime.home'));

Route::view('/anime/home', 'anime.home')->name('anime.home');

Route::get('/anime', [AnimeController::class, 'index'])->name('anime.index');
Route::get('/anime/search', [AnimeController::class, 'search'])->name('anime.search');
Route::get('/anime/{id}', [AnimeController::class, 'show'])->name('anime.show');
