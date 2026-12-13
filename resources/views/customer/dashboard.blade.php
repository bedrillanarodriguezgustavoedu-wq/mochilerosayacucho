@extends('layouts.public')

@section('title', 'Mi cuenta | '.$siteSettings->site_name)
@section('meta_description', 'Consulta tu cuenta de viajero y sigue planeando tu próximo viaje con '.$siteSettings->site_name.'.')
@section('robots', 'noindex,follow')

@section('content')
    <header class="page-hero page-hero-short">
        @include('partials.public-navigation')
        <div class="container page-hero-content">
            <p class="eyebrow"><span></span> Tu espacio de viajero</p>
            <h1>Hola, <em>{{ auth()->user()->name }}</em></h1>
            <p>Tu sesión está iniciada con {{ auth()->user()->email }}.</p>
        </div>
    </header>

    <main class="container section error-page" id="main-content">
        <h2 class="font-serif text-3xl text-slate-900">¿Listo para tu próxima aventura?</h2>
        <p>Explora los paquetes y destinos de {{ $siteSettings->site_name }} o escríbenos para planear un viaje a tu medida.</p>
        <div class="error-actions">
            <a class="button button-pink" href="{{ route('packages.index') }}">Explorar paquetes <span>→</span></a>
            <a class="button button-outline" href="{{ route('contact') }}">Contactar a {{ $siteSettings->site_name }} <span>→</span></a>
        </div>
        <form class="mt-8" method="POST" action="{{ route('customer.logout') }}">
            @csrf
            <button class="text-sm font-semibold text-fuchsia-800 underline" type="submit">Cerrar sesión</button>
        </form>
    </main>
@endsection
