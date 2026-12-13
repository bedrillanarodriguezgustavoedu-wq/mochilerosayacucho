@extends('layouts.public')

@section('title', 'Página no encontrada | '.$siteSettings->site_name)
@section('meta_description', 'La página que buscas no está disponible. Explora los paquetes y experiencias de '.$siteSettings->site_name.'.')
@section('robots', 'noindex,follow')

@section('content')
    <header class="page-hero page-hero-short">
        @include('partials.public-navigation')
        <div class="container page-hero-content">
            <p class="eyebrow"><span></span> Error 404</p>
            <h1>No encontramos<br><em>esta página.</em></h1>
            <p>Puede que el enlace haya cambiado o que la página ya no esté disponible.</p>
        </div>
    </header>

    <main class="container section error-page" id="main-content">
        <p>Prueba con uno de estos enlaces para seguir planeando tu viaje:</p>
        <div class="error-actions">
            <a class="button button-pink" href="{{ route('home') }}">Ir al inicio <span>→</span></a>
            <a class="button button-outline" href="{{ route('packages.index') }}">Explorar paquetes <span>→</span></a>
        </div>
    </main>
@endsection
