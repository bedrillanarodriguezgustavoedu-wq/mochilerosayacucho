<nav class="nav container {{ request()->routeIs('home') ? 'nav-overlay' : 'nav-solid' }}" aria-label="Navegación principal">
    <a class="brand" href="{{ route('home') }}" aria-label="{{ $siteSettings->site_name }} inicio">
        @if ($siteSettings->resolvedLogoUrl())
            <img class="brand-logo" src="{{ $siteSettings->resolvedLogoUrl() }}" alt="">
        @else
            <span class="brand-mark" aria-hidden="true">
                <svg viewBox="0 0 48 48"><path d="M7 34c7-1 10-7 14-15 4 8 8 14 20 15-7 7-27 7-34 0Z"/><path d="M21 19c2-5 4-9 6-12 3 5 5 9 7 13" /></svg>
            </span>
        @endif
        <span class="brand-copy">
            <span class="brand-name">{{ mb_strtoupper($siteSettings->site_name) }}</span>
            @if ($siteSettings->tagline)
                <small class="brand-tagline">{{ $siteSettings->tagline }}</small>
            @endif
        </span>
    </a>

    <button class="menu-toggle" type="button" aria-label="Abrir menú" aria-controls="site-navigation" aria-expanded="false">
        <span></span><span></span>
    </button>

    <div class="nav-links" id="site-navigation">
        <a href="{{ route('home') }}" @if (request()->routeIs('home')) aria-current="page" @endif>Inicio</a>
        <a href="{{ route('about') }}" @if (request()->routeIs('about')) aria-current="page" @endif>Nosotros</a>
        @auth
            @if (auth()->user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}" @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif>Panel admin</a>
            @else
                <a href="{{ route('customer.dashboard') }}" @if (request()->routeIs('customer.dashboard')) aria-current="page" @endif>Mi cuenta</a>
            @endif
        @else
            <a href="{{ route('customer.login') }}" @if (request()->routeIs('customer.login')) aria-current="page" @endif>Iniciar sesión</a>
        @endauth
    </div>
</nav>
