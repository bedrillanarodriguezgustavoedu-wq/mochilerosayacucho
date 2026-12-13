<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Laravel\Socialite\Socialite;
use Laravel\Socialite\Two\InvalidStateException;

class AuthController extends Controller
{
    public function create(): View
    {
        return view('admin.login', [
            'googleConfigured' => $this->googleIsConfigured(),
        ]);
    }

    public function redirectToGoogle(): RedirectResponse
    {
        if (! $this->googleIsConfigured()) {
            return $this->googleLoginError('El acceso con Google aún no está configurado.');
        }

        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(Request $request): RedirectResponse
    {
        if ($request->query('error')) {
            return $this->googleLoginError('No se completó el inicio de sesión con Google.');
        }

        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (InvalidStateException) {
            return $this->googleLoginError('No se pudo validar la sesión de Google. Inténtalo nuevamente.');
        }

        $googleId = trim((string) $googleUser->getId());
        $email = Str::lower(trim((string) $googleUser->getEmail()));
        $rawGoogleUser = $googleUser->getRaw();

        if (
            $googleId === ''
            || ! filter_var($email, FILTER_VALIDATE_EMAIL)
            || ($rawGoogleUser['email_verified'] ?? false) !== true
        ) {
            return $this->googleLoginError('Google debe proporcionar un correo verificado para crear la cuenta.');
        }

        $user = User::query()->where('google_id', $googleId)->first()
            ?? User::query()->where('email', $email)->first();

        if ($user && ($user->role !== 'customer' || ! $user->is_active)) {
            return $this->googleLoginError('Esta cuenta no tiene acceso al área de clientes.');
        }

        if ($user && $user->google_id && $user->google_id !== $googleId) {
            return $this->googleLoginError('Este correo ya está asociado a otra cuenta de Google.');
        }

        if ($user && $user->email !== $email) {
            $emailIsInUse = User::query()
                ->where('email', $email)
                ->whereKeyNot($user->getKey())
                ->exists();

            if ($emailIsInUse) {
                return $this->googleLoginError('No se pudo actualizar el correo de esta cuenta. Contacta al equipo de Andeana.');
            }

            $user->email = $email;
        }

        if (! $user) {
            $googleName = trim((string) $googleUser->getName());

            $user = User::query()->create([
                'name' => $googleName !== '' ? $googleName : Str::before($email, '@'),
                'email' => $email,
                'email_verified_at' => now(),
                'password' => Str::random(64),
                'role' => 'customer',
                'is_active' => true,
                'google_id' => $googleId,
            ]);
        } else {
            $user->google_id = $googleId;
            $user->email_verified_at ??= now();
            $user->save();
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('customer.dashboard');
    }

    public function dashboard(): View
    {
        return view('customer.dashboard');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('customer.login');
    }

    private function googleIsConfigured(): bool
    {
        return filled(config('services.google.client_id'))
            && filled(config('services.google.client_secret'))
            && filled(config('services.google.redirect'));
    }

    private function googleLoginError(string $message): RedirectResponse
    {
        return redirect()
            ->route('customer.login')
            ->withErrors(['google' => $message]);
    }
}
