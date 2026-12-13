<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('partials.site-favicon')
    <title>@yield('title', 'Administración') | {{ $siteSettings->site_name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-shell" style="--admin-primary: {{ $siteSettings->primary_color }}; --admin-accent: {{ $siteSettings->accent_color }};">
    <a class="skip-link" href="#admin-main">Saltar al contenido principal</a>
    <div class="admin-app">
        <button class="admin-sidebar-backdrop" type="button" aria-label="Cerrar menú" data-admin-sidebar-close></button>
        <aside class="admin-sidebar" id="admin-sidebar" aria-label="Menú de administración">
            <a class="admin-brand" href="{{ route('admin.dashboard') }}">
                @if ($siteSettings->resolvedAdminLogoUrl())
                    <img class="admin-brand-image" src="{{ $siteSettings->resolvedAdminLogoUrl() }}" alt="">
                @else
                    <span class="admin-brand-mark" aria-hidden="true">A</span>
                @endif
                <span>{{ mb_strtoupper($siteSettings->site_name) }}<small>ADMINISTRACIÓN</small></span>
            </a>
            <nav class="admin-nav">
                <p class="admin-nav-label">General</p>
                <a class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}" href="{{ route('admin.dashboard') }}" @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif><span aria-hidden="true">⌂</span> Inicio</a>

                <p class="admin-nav-label">Contenido</p>
                <a class="admin-nav-link {{ request()->routeIs('admin.hero-slides.*') ? 'is-active' : '' }}" href="{{ route('admin.hero-slides.index') }}" @if (request()->routeIs('admin.hero-slides.*')) aria-current="page" @endif><span aria-hidden="true">▧</span> Banners</a>
                <a class="admin-nav-link {{ request()->routeIs('admin.destinations.*') ? 'is-active' : '' }}" href="{{ route('admin.destinations.index') }}" @if (request()->routeIs('admin.destinations.*')) aria-current="page" @endif><span aria-hidden="true">⌖</span> Destinos</a>
                <a class="admin-nav-link {{ request()->routeIs('admin.experiences.*') ? 'is-active' : '' }}" href="{{ route('admin.experiences.index') }}" @if (request()->routeIs('admin.experiences.*')) aria-current="page" @endif><span aria-hidden="true">✦</span> Experiencias</a>
                <a class="admin-nav-link {{ request()->routeIs('admin.packages.*') ? 'is-active' : '' }}" href="{{ route('admin.packages.index') }}" @if (request()->routeIs('admin.packages.*')) aria-current="page" @endif><span aria-hidden="true">▣</span> Viajes</a>
                <a class="admin-nav-link {{ request()->routeIs('admin.testimonials.*') ? 'is-active' : '' }}" href="{{ route('admin.testimonials.index') }}" @if (request()->routeIs('admin.testimonials.*')) aria-current="page" @endif><span aria-hidden="true">☆</span> Testimonios</a>

                <p class="admin-nav-label">Sistema</p>
                <a class="admin-nav-link {{ request()->routeIs('admin.settings.*') ? 'is-active' : '' }}" href="{{ route('admin.settings.edit') }}" @if (request()->routeIs('admin.settings.*')) aria-current="page" @endif><span aria-hidden="true">⚙</span> Configuración</a>

                <p class="admin-nav-label">Solicitudes</p>
                <a class="admin-nav-link {{ request()->routeIs('admin.reservations.*') ? 'is-active' : '' }}" href="{{ route('admin.reservations.index') }}" @if (request()->routeIs('admin.reservations.*')) aria-current="page" @endif><span aria-hidden="true">▤</span> Reservas</a>
                <a class="admin-nav-link {{ request()->routeIs('admin.messages.*') ? 'is-active' : '' }}" href="{{ route('admin.messages.index') }}" @if (request()->routeIs('admin.messages.*')) aria-current="page" @endif><span aria-hidden="true">✉</span> Mensajes</a>
            </nav>
            <div class="admin-sidebar-footer">
                <a class="admin-nav-link" href="{{ route('home') }}" target="_blank" rel="noopener"><span aria-hidden="true">↗</span> Ver sitio</a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button class="admin-logout" type="submit"><span aria-hidden="true">⇥</span> Cerrar sesión</button>
                </form>
            </div>
        </aside>

        <div class="admin-workspace">
            <header class="admin-topbar">
                <button class="admin-menu-toggle" type="button" aria-controls="admin-sidebar" aria-expanded="false" aria-label="Abrir menú" data-admin-sidebar-toggle>☰</button>
                <div>
                    <p class="admin-topbar-kicker">{{ $siteSettings->site_name }}</p>
                    <p class="admin-topbar-title">@yield('title', 'Administración')</p>
                </div>
                <span class="admin-user-chip"><span aria-hidden="true">●</span> Administrador</span>
            </header>
            <main class="admin-main" id="admin-main">
                @if (session('status'))
                    <div class="admin-flash" role="status">{{ session('status') }}</div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
