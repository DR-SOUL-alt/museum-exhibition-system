<?php

use App\Http\Controllers\ExhibitionController;
use App\Http\Controllers\MuseumController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('exhibitions.index');
});

Auth::routes();


Route::get('/exhibitions', [ExhibitionController::class, 'index'])->name('exhibitions.index');
Route::get('/museums', [MuseumController::class, 'index'])->name('museums.index');


Route::middleware(['auth'])->group(function () {

    Route::get('/museums/create', [MuseumController::class, 'create'])->name('museums.create');
    Route::post('/museums', [MuseumController::class, 'store'])->name('museums.store');
    Route::get('/museums/{museum}/edit', [MuseumController::class, 'edit'])->name('museums.edit');
    Route::put('/museums/{museum}', [MuseumController::class, 'update'])->name('museums.update');
    Route::delete('/museums/{museum}', [MuseumController::class, 'destroy'])->name('museums.destroy');


    Route::get('/exhibitions/create', [ExhibitionController::class, 'create'])->name('exhibitions.create');
    Route::post('/exhibitions', [ExhibitionController::class, 'store'])->name('exhibitions.store');
    Route::get('/exhibitions/{exhibition}/edit', [ExhibitionController::class, 'edit'])->name('exhibitions.edit');
    Route::put('/exhibitions/{exhibition}', [ExhibitionController::class, 'update'])->name('exhibitions.update');
    Route::delete('/exhibitions/{exhibition}', [ExhibitionController::class, 'destroy'])->name('exhibitions.destroy');
});
