<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Breed;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'breed_id' => ['required', 'integer', 'exists:breeds,id'],
            'city' => ['required', 'in:Нижневартовск,Тюмень'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+\s()\-]+$/'],
        ]);

        $breed = Breed::whereKey($validated['breed_id'])->where('is_active', true)->exists();
        if (! $breed) {
            return back()->withErrors(['breed_id' => 'Выберите доступную породу.'])->withInput();
        }

        Booking::create($validated);

        return redirect()->route('home')->with(
            'booking_success',
            'Спасибо! Заявка отправлена. Мы свяжемся с вами для подтверждения записи.'
        )->withFragment('booking');
    }
}
