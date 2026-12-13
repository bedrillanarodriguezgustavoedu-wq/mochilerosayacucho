@extends('layouts.public')

@section('title', $experience->name.' | '.$siteSettings->site_name)
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($experience->description ?: 'Conoce '.$experience->name.' y consulta disponibilidad con '.$siteSettings->site_name.'.'), 155))

@section('content')
    <header class="page-hero page-hero-short">
        @include('partials.public-navigation')
        <div class="container page-hero-content">
            <a class="back-link" href="{{ route('experiences.index') }}">← Todas las experiencias</a>
            <p class="eyebrow"><span></span> {{ $experience->destination?->country ?? 'Experiencia '.$siteSettings->site_name }}</p>
            <h1>{{ $experience->name }}</h1>
        </div>
    </header>

    <main class="container section detail-page" id="main-content">
        <div class="detail-layout">
            <div class="detail-main">
                <img class="detail-image" src="{{ $experience->featured_image ?: 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1400&q=85' }}" alt="{{ $experience->name }}">
                @if ($experience->description)
                    <p class="detail-lead">{{ $experience->description }}</p>
                @endif
            </div>
            <aside class="detail-aside">
                <p class="eyebrow dark"><span></span> Una forma distinta de explorar</p>
                <h2>{{ $experience->destination?->name ?? 'Una experiencia '.$siteSettings->site_name }}</h2>
                <dl class="detail-facts">
                    <div><dt>Duración</dt><dd>{{ $experience->duration_minutes ? number_format($experience->duration_minutes / 60, 1).' horas' : 'Por confirmar' }}</dd></div>
                    <div><dt>Precio (USD)</dt><dd class="detail-price">{{ $experience->price !== null ? '$'.number_format((float) $experience->price, 2) : 'Consultar' }}</dd></div>
                </dl>
                <p class="detail-note">Cuéntanos qué fechas tienes en mente y te ayudaremos a consultar la disponibilidad.</p>
                <a class="button button-pink" href="{{ route('contact') }}">Consultar disponibilidad <span>→</span></a>
            </aside>
        </div>

        @if ($relatedExperiences->isNotEmpty())
            <section class="related-section">
                <div class="section-heading compact">
                    <div>
                        <p class="eyebrow dark"><span></span> Sigue explorando</p>
                        <h2>Más <em>experiencias</em></h2>
                    </div>
                </div>
                <div class="catalog-grid">
                    @foreach ($relatedExperiences as $relatedExperience)
                        <article class="catalog-card">
                            <a class="journey-image" href="{{ route('experiences.show', ['experience' => $relatedExperience->slug]) }}">
                                <img src="{{ $relatedExperience->featured_image ?: 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=900&q=85' }}" alt="{{ $relatedExperience->name }}" loading="lazy">
                            </a>
                            <div class="catalog-card-content">
                                <p class="catalog-location">{{ $relatedExperience->destination?->name ?? 'Experiencia '.$siteSettings->site_name }}</p>
                                <h2><a href="{{ route('experiences.show', ['experience' => $relatedExperience->slug]) }}">{{ $relatedExperience->name }}</a></h2>
                                <a class="text-link" href="{{ route('experiences.show', ['experience' => $relatedExperience->slug]) }}">Ver experiencia <span>→</span></a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif
    </main>
@endsection
