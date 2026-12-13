<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Destination;
use App\Models\Experience;
use App\Models\Package;
use App\Models\Reservation;
use App\Models\Testimonial;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'destinationCount' => Destination::query()->count(),
            'experienceCount' => Experience::query()->count(),
            'packageCount' => Package::query()->count(),
            'testimonialCount' => Testimonial::query()->count(),
            'pendingReservationCount' => Reservation::query()->where('status', 'pending')->count(),
            'newMessageCount' => ContactMessage::query()->where('status', 'new')->count(),
            'latestReservations' => Reservation::query()
                ->with('package:id,name')
                ->latest()
                ->limit(5)
                ->get(),
        ]);
    }
}
