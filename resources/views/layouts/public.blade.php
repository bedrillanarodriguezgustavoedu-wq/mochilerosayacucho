<!DOCTYPE html>
<html lang="es">
<head>
    @php
        $siteSettings ??= \App\Models\SiteSetting::query()->find(1) ?? new \App\Models\SiteSetting;
        $defaultSeoTitle = $siteSettings->seo_title ?: trim($siteSettings->site_name.' | '.$siteSettings->tagline, ' |');
        $defaultSeoDescription = $siteSettings->seo_description ?: 'Explora destinos, compara paquetes y planea tu próximo viaje con '.$siteSettings->site_name.'.';
    @endphp
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="{{ $siteSettings->primary_color }}">
    <meta name="description" content="{{ trim($__env->yieldContent('meta_description', $defaultSeoDescription)) }}">
    <meta name="robots" content="{{ trim($__env->yieldContent('robots', 'index,follow')) }}">
    <meta property="og:site_name" content="{{ $siteSettings->site_name }}">
    <meta property="og:title" content="{{ trim($__env->yieldContent('title', $defaultSeoTitle)) }}">
    <meta property="og:description" content="{{ trim($__env->yieldContent('meta_description', $defaultSeoDescription)) }}">
    <meta property="og:type" content="website">
    <link rel="canonical" href="{{ url()->current() }}">
    @include('partials.site-favicon')
    <title>{{ trim($__env->yieldContent('title', $defaultSeoTitle)) }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body id="site-top" style="--ink: {{ $siteSettings->primary_color }}; --forest: {{ $siteSettings->primary_color }}; --sage: {{ $siteSettings->accent_color }}; --orange: {{ $siteSettings->accent_color }};">
    <a class="skip-link" href="#main-content">Saltar al contenido principal</a>
    @if (session('status'))
        <div class="container flash-message" role="status">{{ session('status') }}</div>
    @endif
    @yield('content')
    @include('partials.public-footer')
</body>
</html>
