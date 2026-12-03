<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\AdminPanelController;
use App\Http\Controllers\Admin\BookingAdminController;
use App\Http\Controllers\Admin\BreedAdminController;
use App\Http\Controllers\Admin\PriceAdminController;
use App\Http\Controllers\Admin\SpecialistAdminController;
use App\Models\Breed;
use App\Models\Specialist;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $breeds = Breed::where('is_active', true)
        ->with(['prices.service'])
        ->orderBy('animal_type')
        ->orderBy('name')
        ->get();
    $specialists = Specialist::where('is_active', true)
        ->orderBy('sort_order')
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
        'specialists' => $specialists,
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

Route::get('/account', [AccountController::class, 'index'])->middleware('auth')->name('account');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [AdminPanelController::class, 'index'])->name('index');
    Route::resource('breeds', BreedAdminController::class)->except('show')->parameters(['breeds' => 'breed']);
    Route::get('/prices', [PriceAdminController::class, 'index'])->name('prices.index');
    Route::post('/prices/{breed}/attach', [PriceAdminController::class, 'attach'])->name('prices.attach');
    Route::put('/prices/{breed}/{service}', [PriceAdminController::class, 'update'])->name('prices.update');
    Route::delete('/prices/{breed}/{service}', [PriceAdminController::class, 'detach'])->name('prices.detach');
    Route::resource('specialists', SpecialistAdminController::class)->except('show')->parameters(['specialists' => 'specialist']);
    Route::get('/bookings', [BookingAdminController::class, 'index'])->name('bookings.index');
    Route::put('/bookings/{booking}/status', [BookingAdminController::class, 'updateStatus'])->name('bookings.status');
});
