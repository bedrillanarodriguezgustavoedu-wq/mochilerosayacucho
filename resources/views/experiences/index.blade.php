@extends('layouts.public')

@section('title', 'Experiencias | '.$siteSettings->site_name)
@section('meta_description', 'Descubre experiencias publicadas por '.$siteSettings->site_name.' y consulta su destino, duración y precio.')

@section('content')
    <header class="page-hero">
        @include('partials.public-navigation')
        <div class="container page-hero-content">
            <p class="eyebrow"><span></span> Momentos que hacen el viaje</p>
            <h1>Vive cada destino<br><em>de cerca.</em></h1>
            <p>Actividades para conectar con la naturaleza, la cultura y las personas de cada lugar.</p>
        </div>
    </header>

    <main class="container section catalog-page" id="main-content">
        <div class="section-heading">
            <div>
                <p class="eyebrow dark"><span></span> Experiencias publicadas</p>
                <h2>Encuentra tu <em>momento</em></h2>
            </div>
            <span class="catalog-count">{{ $experiences->total() }} {{ $experiences->total() === 1 ? 'experiencia' : 'experiencias' }}</span>
        </div>
        <div class="catalog-grid">
            @forelse ($experiences as $experience)
                <article class="catalog-card">
                    <a class="journey-image" href="{{ route('experiences.show', ['experience' => $experience->slug]) }}" aria-label="Ver {{ $experience->name }}">
                        <img src="{{ $experience->featured_image ?: 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=900&q=85' }}" alt="{{ $experience->name }}" loading="lazy">
                        @if ($experience->is_featured)
                            <span>Destacada</span>
                        @endif
                    </a>
                    <div class="catalog-card-content">
                        <p class="catalog-location">{{ $experience->destination?->name ?? 'Experiencia '.$siteSettings->site_name }}{{ $experience->destination && $experience->destination->country !== $experience->destination->name ? ', '.$experience->destination->country : '' }}</p>
                        <h2><a href="{{ route('experiences.show', ['experience' => $experience->slug]) }}">{{ $experience->name }}</a></h2>
                        @if ($experience->description)
                            <p class="catalog-description">{{ $experience->description }}</p>
                        @endif
                        <div class="catalog-card-footer">
                            <span>{{ $experience->duration_minutes ? number_format($experience->duration_minutes / 60, 1).' horas' : 'Duración flexible' }}</span>
                            <strong>{{ $experience->price !== null ? '$'.number_format((float) $experience->price, 0).' USD' : 'Consultar' }}</strong>
                        </div>
                        <a class="catalog-reserve" href="{{ route('experiences.show', ['experience' => $experience->slug]) }}">Conocer experiencia</a>
                    </div>
                </article>
            @empty
                <p class="catalog-empty">Estamos preparando nuevas experiencias. Vuelve pronto para descubrirlas.</p>
            @endforelse
        </div>
        <div class="catalog-pagination">{{ $experiences->links() }}</div>
    </main>
@endsection
