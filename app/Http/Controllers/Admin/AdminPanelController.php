<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Breed;
use App\Models\Specialist;
use Illuminate\View\View;

class AdminPanelController extends Controller
{
    public function index(): View
    {
        return view('admin.index', [
            'breedCount' => Breed::count(),
            'specialistCount' => Specialist::where('is_active', true)->count(),
            'newBookingCount' => Booking::where('status', 'Новая')->count(),
            'bookingCount' => Booking::count(),
        ]);
    }
}
