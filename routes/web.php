<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\AuthController;
use App\Models\Breed;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $breeds = Breed::where('is_active', true)
        ->with(['prices.service'])
        ->orderBy('animal_type')
        ->orderBy('name')
        ->get();

    $breedPriceData = $breeds->mapWithKeys(function (Breed $breed) {
        $services = $breed->prices
            ->groupBy('service_id')
            ->map(function ($prices) {
                $servicePrices = [];
                foreach ($prices as $price) {
                    $servicePrices[$price->groomer_level] = (int) $price->price;
                }

                return [
                    'service' => $prices->first()->service->name,
                    'prices' => $servicePrices,
                ];
            })
            ->values();

        return [$breed->name => $services];
    });

    return view('welcome', [
        'breeds' => $breeds,
        'breedPriceData' => $breedPriceData,
    ]);
})->name('home');
Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'show'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
