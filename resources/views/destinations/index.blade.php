@extends('layouts.public')

@section('title', 'Destinos del Perú | '.$siteSettings->site_name)
@section('meta_description', 'Explora destinos del Perú publicados por '.$siteSettings->site_name.' y encuentra las rutas disponibles para conocerlos.')

@section('content')
    <header class="page-hero">
        @include('partials.public-navigation')
        <div class="container page-hero-content">
            <p class="eyebrow"><span></span> Lugares para descubrir</p>
            <h1>Descubre el Perú<br><em>a tu manera.</em></h1>
            <p>Conoce sus paisajes, cultura y lugares únicos; revisa las rutas disponibles para planear tu próximo viaje.</p>
        </div>
    </header>

    <main class="container section catalog-page" id="main-content">
        <div class="section-heading">
            <div>
                <p class="eyebrow dark"><span></span> Destinos publicados</p>
                <h2>El Perú te <em>espera</em></h2>
            </div>
            <span class="catalog-count">{{ $destinations->total() }} {{ $destinations->total() === 1 ? 'destino' : 'destinos' }}</span>
        </div>
        <div class="catalog-grid">
            @forelse ($destinations as $destination)
                <article class="catalog-card">
                    <a class="journey-image" href="{{ route('destinations.show', ['destination' => $destination->slug]) }}" aria-label="Explorar destino {{ $destination->name }}">
                        <img src="{{ $destination->featured_image ?: 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=900&q=85' }}" alt="{{ $destination->name }}, {{ $destination->country }}" loading="lazy">
                        @if ($destination->is_featured)
                            <span>Destacado</span>
                        @endif
                    </a>
                    <div class="catalog-card-content">
                        <p class="catalog-location">{{ $destination->region ? $destination->region.', ' : '' }}{{ $destination->country }}</p>
                        <h2><a href="{{ route('destinations.show', ['destination' => $destination->slug]) }}">{{ $destination->name }}</a></h2>
                        @if ($destination->short_description)
                            <p class="catalog-description">{{ $destination->short_description }}</p>
                        @endif
                        <div class="catalog-card-footer">
                            <span>{{ $destination->published_packages_count }} {{ $destination->published_packages_count === 1 ? 'paquete' : 'paquetes' }}</span>
                            @if ($destination->starting_price !== null)
                                <strong>Desde ${{ number_format((float) $destination->starting_price, 0) }} USD</strong>
                            @else
                                <span>Explora sus rutas</span>
                            @endif
                        </div>
                        <a class="catalog-reserve" href="{{ route('destinations.show', ['destination' => $destination->slug]) }}">Conocer destino</a>
                    </div>
                </article>
            @empty
                <p class="catalog-empty">Todavía no hay destinos publicados. Escríbenos y te ayudaremos a planear tu viaje.</p>
            @endforelse
        </div>
        <div class="catalog-pagination">{{ $destinations->links() }}</div>
    </main>
@endsection
