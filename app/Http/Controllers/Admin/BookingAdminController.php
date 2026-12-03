<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingAdminController extends Controller
{
    private const STATUSES = ['Новая', 'Подтверждена', 'Завершена', 'Отменена'];

    public function index(): View
    {
        return view('admin.bookings.index', [
            'bookings' => Booking::with('breed')->latest()->paginate(25),
            'statuses' => self::STATUSES,
        ]);
    }

    public function updateStatus(Request $request, Booking $booking): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', 'in:'.implode(',', self::STATUSES)]]);
        $booking->update($data);

        return redirect()->route('admin.bookings.index')->with('success', 'Статус заявки обновлён.');
    }
}
