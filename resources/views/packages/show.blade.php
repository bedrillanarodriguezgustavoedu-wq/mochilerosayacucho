@extends('layouts.public')

@section('title', $package->name.' | '.$siteSettings->site_name)
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($package->summary ?: $package->description ?: 'Consulta los detalles y solicita información sobre '.$package->name.'.'), 155))

@section('content')
    @php($whatsappReservationUrl = $package->whatsappReservationUrl($siteSettings->whatsapp_url))
    <header class="page-hero page-hero-short">
        @include('partials.public-navigation')
        <div class="container page-hero-content">
            <a class="back-link" href="{{ route('packages.index') }}">← Todos los paquetes</a>
            <p class="eyebrow"><span></span> {{ $package->destination?->country ?? 'Viaje '.$siteSettings->site_name }}</p>
            <h1>{{ $package->name }}</h1>
        </div>
    </header>

    <main class="container section detail-page" id="main-content">
        <div class="detail-layout">
            <div class="detail-main">
                <img class="detail-image" src="{{ $package->resolvedFeaturedImageUrl() ?: $package->destination?->featured_image ?: 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1400&q=85' }}" alt="{{ $package->name }}">
                @if ($package->summary)
                    <p class="detail-lead">{{ $package->summary }}</p>
                @endif
                @if ($package->description)
                    <div class="detail-description">{{ $package->description }}</div>
                @endif
            </div>
            <aside class="detail-aside">
                <p class="eyebrow dark"><span></span> Detalles del viaje</p>
                <h2>{{ $package->destination?->name ?? 'Destino por descubrir' }}</h2>
                <dl class="detail-facts">
                    <div><dt>Duración</dt><dd>{{ $package->duration_days }} {{ $package->duration_days === 1 ? 'día' : 'días' }}</dd></div>
                    @if ($package->max_travelers)
                        <div><dt>Grupo máximo</dt><dd>{{ $package->max_travelers }} viajeros</dd></div>
                    @endif
                    <div><dt>Precio por persona (USD)</dt><dd class="detail-price">${{ number_format((float) $package->price, 2) }}</dd></div>
                </dl>
                <p class="detail-note">La solicitud no confirma la reserva ni requiere pago en esta página. El equipo revisará los detalles contigo.</p>
                @if ($whatsappReservationUrl)
                    <a class="button button-pink" href="{{ $whatsappReservationUrl }}" target="_blank" rel="noopener noreferrer">Reservar por WhatsApp <span>→</span></a>
                @else
                    <a class="button button-pink" href="{{ route('reservations.create', ['paquete' => $package->id]) }}">Solicitar este viaje <span>→</span></a>
                @endif
            </aside>
        </div>

        @if ($relatedPackages->isNotEmpty())
            <section class="related-section">
                <div class="section-heading compact">
                    <div>
                        <p class="eyebrow dark"><span></span> También puedes explorar</p>
                        <h2>Otras rutas <em>para ti</em></h2>
                    </div>
                </div>
                <div class="catalog-grid">
                    @foreach ($relatedPackages as $relatedPackage)
                        <article class="catalog-card">
                            <a class="journey-image" href="{{ route('packages.show', ['package' => $relatedPackage->slug]) }}">
                                <img src="{{ $relatedPackage->resolvedFeaturedImageUrl() ?: $relatedPackage->destination?->featured_image ?: 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=900&q=85' }}" alt="{{ $relatedPackage->name }}" loading="lazy">
                                <span>{{ $relatedPackage->duration_days }} días</span>
                            </a>
                            <div class="catalog-card-content">
                                <p class="catalog-location">{{ $relatedPackage->destination?->name ?? 'Viaje '.$siteSettings->site_name }}</p>
                                <h2><a href="{{ route('packages.show', ['package' => $relatedPackage->slug]) }}">{{ $relatedPackage->name }}</a></h2>
                                <div class="catalog-card-footer">
                                    <strong>Desde ${{ number_format((float) $relatedPackage->price, 0) }} USD</strong>
                                    <a class="text-link" href="{{ route('packages.show', ['package' => $relatedPackage->slug]) }}">Detalles <span>→</span></a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif
    </main>
@endsection
