<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'breed' => ['required', 'string', 'max:100'],
            'city' => ['required', 'in:Нижневартовск,Тюмень'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+\s()\-]+$/'],
        ]);

        Booking::create($validated);

        return redirect()->route('home')->with(
            'booking_success',
            'Спасибо! Заявка отправлена. Мы свяжемся с вами для подтверждения записи.'
        )->withFragment('booking');
    }
}