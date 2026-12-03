<?php

namespace App\Http\Controllers;

use App\Models\Breed;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        if (! $request->user()) {
            return redirect()->route('login')->with('status', 'Войдите или зарегистрируйтесь, чтобы отправить заявку и видеть её статус.');
        }

        $validated = $request->validate([
            'breed_id' => ['required', 'integer', 'exists:breeds,id'],
            'city' => ['required', 'in:Нижневартовск,Тюмень'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+\s()\-]+$/'],
        ]);

        $breed = Breed::whereKey($validated['breed_id'])->where('is_active', true)->exists();
        if (! $breed) {
            return back()->withErrors(['breed_id' => 'Выберите доступную породу.'])->withInput();
        }

        $request->user()->bookings()->create($validated);

        return redirect()->route('account')->with(
            'booking_success',
            'Спасибо! Заявка отправлена. Мы свяжемся с вами для подтверждения записи.'
        );
    }
}
