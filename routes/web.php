<?php

use App\Livewire\Wedding\WeddingShow;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/{slug}', WeddingShow::class)
    ->name('weddings.show')
    ->where('slug', '^(?!admin)(?!filament)(?!livewire)(?!_debugbar)(?!storage)(?!vendor).*');
