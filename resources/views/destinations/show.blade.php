@extends('layouts.public')

@section('title', $destination->name.' | '.$siteSettings->site_name)
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($destination->short_description ?: $destination->description ?: 'Descubre '.$destination->name.', '.$destination->country.', con '.$siteSettings->site_name.'.'), 155))

@section('content')
    <header class="page-hero page-hero-short">
        @include('partials.public-navigation')
        <div class="container page-hero-content">
            <a class="back-link" href="{{ route('destinations.index') }}">← Todos los destinos</a>
            <p class="eyebrow"><span></span> {{ $destination->region ? $destination->region.', ' : '' }}{{ $destination->country }}</p>
            <h1>{{ $destination->name }}</h1>
            @if ($destination->short_description)
                <p>{{ $destination->short_description }}</p>
            @endif
        </div>
    </header>

    <main class="container section detail-page" id="main-content">
        <div class="detail-layout">
            <div class="detail-main">
                <img class="detail-image" src="{{ $destination->featured_image ?: 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1400&q=85' }}" alt="{{ $destination->name }}, {{ $destination->country }}">
                @if ($destination->description)
                    <div class="detail-description">{{ $destination->description }}</div>
                @endif
            </div>
            <aside class="detail-aside">
                <p class="eyebrow dark"><span></span> Prepara tu visita</p>
                <h2>{{ $destination->name }}</h2>
                <dl class="detail-facts">
                    <div><dt>País</dt><dd>{{ $destination->country }}</dd></div>
                    @if ($destination->region)
                        <div><dt>Región</dt><dd>{{ $destination->region }}</dd></div>
                    @endif
                    <div><dt>Paquetes disponibles</dt><dd>{{ $packages->total() }}</dd></div>
                    @if ($destination->starting_price !== null)
                        <div><dt>Precio desde</dt><dd class="detail-price">${{ number_format((float) $destination->starting_price, 2) }} USD</dd></div>
                    @endif
                </dl>
                <p class="detail-note">Revisa las rutas disponibles para este destino o cuéntanos qué tipo de viaje tienes en mente.</p>
                <a class="button button-pink" href="#paquetes">Ver paquetes <span>→</span></a>
            </aside>
        </div>

        <section class="related-section" id="paquetes" aria-labelledby="destination-packages-title">
            <div class="section-heading compact">
                <div>
                    <p class="eyebrow dark"><span></span> Viajes para este lugar</p>
                    <h2 id="destination-packages-title">Paquetes en <em>{{ $destination->name }}</em></h2>
                </div>
            </div>
            @if ($packages->total() > 0)
                <div class="catalog-grid">
                    @foreach ($packages as $package)
                        @php($whatsappReservationUrl = $package->whatsappReservationUrl($siteSettings->whatsapp_url))
                        <article class="catalog-card">
                            <a class="journey-image" href="{{ route('packages.show', ['package' => $package->slug]) }}" aria-label="Ver {{ $package->name }}">
                                <img src="{{ $package->resolvedFeaturedImageUrl() ?: $destination->featured_image ?: 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=900&q=85' }}" alt="{{ $package->name }}" loading="lazy">
                                <span>{{ $package->duration_days }} {{ $package->duration_days === 1 ? 'día' : 'días' }}</span>
                            </a>
                            <div class="catalog-card-content">
                                <p class="catalog-location">{{ $destination->name }}, {{ $destination->country }}</p>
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
                    @endforeach
                </div>
                <div class="catalog-pagination">{{ $packages->links() }}</div>
            @else
                <p class="catalog-empty">Aún no hay paquetes publicados para este destino. <a href="{{ route('contact') }}">Consúltanos</a> para conversar sobre tu viaje.</p>
            @endif
        </section>
    </main>
@endsection
