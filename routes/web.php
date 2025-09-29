<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ActorController;
use App\Http\Controllers\FilmController;
use App\Http\Controllers\RentalController;

Route::get('/', function(){ return redirect()->route('actors.index'); });

Route::resource('actors', ActorController::class);
Route::resource('films', FilmController::class);
Route::get('/rentals/create', [RentalController::class, 'create'])->name('rentals.create');
Route::post('/rentals', [RentalController::class, 'store'])->name('rentals.store');


