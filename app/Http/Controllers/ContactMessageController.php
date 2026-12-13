<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ContactMessageController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        ContactMessage::query()->create($request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'subject' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ]));

        if ($request->routeIs('contact-page.store')) {
            return redirect()
                ->route('contact')
                ->with('status', 'Tu mensaje fue enviado correctamente.');
        }

        return redirect()
            ->route('contact')
            ->with('status', 'Tu mensaje fue enviado correctamente.');
    }
}
