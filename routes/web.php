<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';

use App\Http\Controllers\RankingController;

// Ilagay ito sa pinakababa
Route::middleware(['auth'])->group(function () {
    Route::get('/rankings', [RankingController::class, 'index'])->name('rankings.index');
    Route::post('/rankings', [RankingController::class, 'store'])->name('rankings.store');
    Route::delete('/rankings/reset', [RankingController::class, 'reset'])->name('rankings.reset');
});

Route::get('/fix-liveries', function () {
    foreach (\App\Models\Team::all() as $team) {
        // Gagawin nitong lowercase at lalagyan ng underscore (ex: "Red Bull Racing" -> "red_bull_racing.png")
        $filename = strtolower(str_replace(' ', '_', $team->name)) . '.jpg';
        $team->update(['livery_image_path' => 'liveries/' . $filename]);
    }
    return "Database fixed! Pwede mo na i-refresh ang rankings page mo.";
});
