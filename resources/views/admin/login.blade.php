<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('partials.site-favicon')
    <title>Iniciar sesión | {{ $siteSettings->site_name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="grid min-h-screen place-items-center bg-emerald-950 px-5 py-10 text-slate-900">
    <a class="skip-link" href="#login-main">Saltar al contenido principal</a>
    <main class="w-full max-w-md rounded-2xl bg-white p-8 shadow-xl" id="login-main">
        <a class="text-sm text-emerald-800 underline" href="{{ route('home') }}">← Volver al sitio</a>
        @if ($siteSettings->resolvedAdminLogoUrl())
            <img class="admin-login-logo mt-6" src="{{ $siteSettings->resolvedAdminLogoUrl() }}" alt="">
        @endif
        <p class="mt-8 text-xs font-semibold uppercase tracking-[0.25em] text-emerald-800">{{ $siteSettings->site_name }}</p>
        <h1 class="mt-2 text-3xl font-semibold">Iniciar sesión</h1>
        <p class="mt-2 text-slate-600">Elige cómo quieres ingresar a tu cuenta.</p>

        @error('google')
            <p class="mt-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">{{ $message }}</p>
        @enderror

        <section class="mt-7" aria-labelledby="admin-login-title">
            <h2 class="text-lg font-semibold" id="admin-login-title">Administración</h2>
            <p class="mt-1 text-sm text-slate-600">Ingresa con la cuenta de administrador.</p>

            <form class="mt-5 grid gap-5" method="POST" action="{{ route('admin.login.store') }}">
                @csrf
                <label class="grid gap-2 text-sm font-medium">
                    Correo electrónico
                    <input class="rounded-lg border border-slate-300 px-3 py-2.5" type="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
                    @error('email')
                        <span class="text-sm text-red-700">{{ $message }}</span>
                    @enderror
                </label>
                <label class="grid gap-2 text-sm font-medium">
                    Contraseña
                    <input class="rounded-lg border border-slate-300 px-3 py-2.5" type="password" name="password" autocomplete="current-password" required>
                    @error('password')
                        <span class="text-sm text-red-700">{{ $message }}</span>
                    @enderror
                </label>
                <label class="flex items-center gap-2 text-sm text-slate-700">
                    <input type="checkbox" name="remember" value="1">
                    Mantener la sesión iniciada
                </label>
                <button class="rounded-lg bg-emerald-900 px-4 py-3 font-semibold text-white hover:bg-emerald-800" type="submit">Iniciar sesión</button>
            </form>
        </section>

        <div class="my-7 flex items-center gap-4 text-sm text-slate-500" aria-hidden="true">
            <span class="h-px flex-1 bg-slate-200"></span>
            <span>o</span>
            <span class="h-px flex-1 bg-slate-200"></span>
        </div>

        <section aria-labelledby="customer-login-title">
            <h2 class="text-lg font-semibold" id="customer-login-title">Clientes</h2>
            <p class="mt-1 text-sm text-slate-600">Ingresa de forma segura con tu cuenta personal de Google.</p>

            @if ($googleConfigured)
                <a class="mt-4 flex w-full items-center justify-center gap-3 rounded-lg border border-slate-300 px-4 py-3 font-semibold text-slate-800 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-emerald-700 focus:ring-offset-2" href="{{ route('customer.google.redirect') }}">
                    <span class="text-lg font-bold text-blue-600" aria-hidden="true">G</span>
                    Continuar con Google
                </a>
            @else
                <p class="mt-4 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900" role="status">
                    El inicio de sesión con Google todavía no está configurado. El administrador debe completar la configuración OAuth.
                </p>
            @endif
        </section>
    </main>
</body>
</html>
