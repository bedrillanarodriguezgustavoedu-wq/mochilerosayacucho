<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\Reservation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ReservationController extends Controller
{
    public function create(): View
    {
        return view('reservations.create', [
            'packages' => Package::query()
                ->where('is_published', true)
                ->with('destination:id,name,country')
                ->orderByDesc('is_featured')
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'package_id' => [
                'required',
                'integer',
                Rule::exists('packages', 'id')->where('is_published', true),
            ],
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['required', 'email', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:255'],
            'travel_date' => ['required', 'date', 'after_or_equal:today'],
            'travelers' => ['required', 'integer', 'min:1', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $package = Package::query()->findOrFail($validated['package_id']);

        if ($package->max_travelers !== null && $validated['travelers'] > $package->max_travelers) {
            return back()
                ->withErrors(['travelers' => 'Este paquete no admite tantos viajeros.'])
                ->withInput();
        }

        Reservation::query()->create([
            ...$validated,
            'total_amount' => round((float) $package->price * $validated['travelers'], 2),
        ]);

        return redirect()
            ->route('reservations.create', ['paquete' => $package->id])
            ->with('status', 'Recibimos tu solicitud de viaje. Nos pondremos en contacto contigo.');
    }
}
