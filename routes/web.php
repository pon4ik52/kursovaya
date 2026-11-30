<?php

use App\Http\Controllers\BookingController;
use App\Models\Breed;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome', [
        'breeds' => Breed::where('is_active', true)->orderBy('animal_type')->orderBy('name')->get(),
    ]);
})->name('home');
Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
