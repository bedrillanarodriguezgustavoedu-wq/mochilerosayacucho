<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    public function index(): View
    {
        return view('admin.messages.index', [
            'messages' => ContactMessage::query()->latest()->paginate(15),
        ]);
    }

    public function update(Request $request, ContactMessage $contactMessage): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['new', 'read', 'replied'])],
        ]);

        $contactMessage->update([
            ...$validated,
            'read_at' => $validated['status'] === 'new'
                ? null
                : ($contactMessage->read_at ?? now()),
        ]);

        return redirect()
            ->route('admin.messages.index')
            ->with('status', 'Estado del mensaje actualizado.');
    }
}
