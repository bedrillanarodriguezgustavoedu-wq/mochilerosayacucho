@extends('layouts.public')

@section('title', 'Paquetes de viaje | '.$siteSettings->site_name)
@section('meta_description', 'Compara paquetes de viaje, consulta precios y duración, y encuentra una ruta que se adapte a ti.')

@section('content')
    <header class="page-hero">
        @include('partials.public-navigation')
        <div class="container page-hero-content">
            <p class="eyebrow"><span></span> Rutas para cada manera de viajar</p>
            <h1>Paquetes para salir<br><em>a descubrir.</em></h1>
            <p>Compara duración, destino y precio; encuentra el viaje que mejor encaja contigo.</p>
        </div>
    </header>

    <main class="container section catalog-page" id="main-content">
        <div class="section-heading">
            <div>
                <p class="eyebrow dark"><span></span> Viajes disponibles</p>
                <h2>Elige tu próxima <em>ruta</em></h2>
            </div>
            <span class="catalog-count">{{ $packages->total() }} {{ $packages->total() === 1 ? 'paquete' : 'paquetes' }}</span>
        </div>
        <div class="catalog-grid">
            @forelse ($packages as $package)
                @php($whatsappReservationUrl = $package->whatsappReservationUrl($siteSettings->whatsapp_url))
                <article class="catalog-card">
                    <a class="journey-image" href="{{ route('packages.show', ['package' => $package->slug]) }}" aria-label="Ver {{ $package->name }}">
                        <img src="{{ $package->resolvedFeaturedImageUrl() ?: $package->destination?->featured_image ?: 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=900&q=85' }}" alt="{{ $package->name }}" loading="lazy">
                        <span>{{ $package->duration_days }} {{ $package->duration_days === 1 ? 'día' : 'días' }}</span>
                    </a>
                    <div class="catalog-card-content">
                        <p class="catalog-location">{{ $package->destination?->name ?? 'Viaje '.$siteSettings->site_name }}{{ $package->destination && $package->destination->country !== $package->destination->name ? ', '.$package->destination->country : '' }}</p>
                        <h2><a href="{{ route('packages.show', ['package' => $package->slug]) }}">{{ $package->name }}</a></h2>
                        @if ($package->summary)
                            <p class="catalog-description">{{ $package->summary }}</p>
                        @endif
                        <div class="catalog-card-footer">
                            <strong>Desde ${{ number_format((float) $package->price, 0) }} USD</strong>
                            <a class="text-link" href="{{ route('packages.show', ['package' => $package->slug]) }}">Ver detalles <span>→</span></a>
                        </div>
                        @if ($whatsappReservationUrl)
                            <a class="catalog-reserve" href="{{ $whatsappReservationUrl }}" target="_blank" rel="noopener noreferrer">Reservar por WhatsApp</a>
                        @else
                            <a class="catalog-reserve" href="{{ route('reservations.create', ['paquete' => $package->id]) }}">Solicitar reserva</a>
                        @endif
                    </div>
                </article>
            @empty
                <p class="catalog-empty">Estamos preparando nuevos paquetes. Escríbenos y te ayudaremos a planear tu ruta.</p>
            @endforelse
        </div>
        <div class="catalog-pagination">{{ $packages->links() }}</div>
    </main>
@endsection
