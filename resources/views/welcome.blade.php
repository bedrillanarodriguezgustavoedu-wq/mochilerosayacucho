@extends('layouts.public')

@section('title', $siteSettings->seo_title ?: trim($siteSettings->site_name.' | '.$siteSettings->tagline, ' |'))
@section('meta_description', $siteSettings->seo_description ?: 'Explora destinos, compara paquetes de viaje y solicita una reserva con el equipo de '.$siteSettings->site_name.'.')

@section('content')
    <header class="hero" id="inicio">
        <div class="announcement-bar">
            <div class="container announcement-inner">
                <span class="announcement-dot" aria-hidden="true"></span>
                <span>Tu próxima aventura empieza con una buena idea.</span>
                <a href="#buscar">Vamos a planearla <span aria-hidden="true">→</span></a>
            </div>
        </div>
        <div class="hero-media" aria-hidden="true">
            @if ($heroSlides->isNotEmpty())
                @foreach ($heroSlides as $slide)
                    <div class="hero-media-slide {{ $loop->first ? 'is-active' : '' }}" data-hero-slide>
                        <img src="{{ $slide->resolvedImageUrl() }}" alt="">
                    </div>
                @endforeach
            @else
                <div class="hero-media-slide is-active">
                    <img src="https://images.unsplash.com/photo-1530789253388-582c481c54b0?auto=format&fit=crop&w=1500&q=90" alt="">
                </div>
            @endif
        </div>
        @include('partials.public-navigation')

        @php
            $firstHeroSlide = $heroSlides->first();
            $hasVisibleOverlayText = (bool) ($firstHeroSlide?->show_overlay_text);
            $hasVisibleFeaturedCard = (bool) ($firstHeroSlide?->show_featured_card);
        @endphp
        <div class="hero-content container {{ $hasVisibleOverlayText === false && $hasVisibleFeaturedCard === false ? 'is-image-only' : '' }}">
            <div class="hero-copy-block">
                @if ($heroSlides->isNotEmpty())
                    @foreach ($heroSlides as $slide)
                        <article class="hero-copy-slide {{ $loop->first ? 'is-active' : '' }} {{ $slide->show_overlay_text ? '' : 'is-hidden-by-setting' }}" data-hero-copy data-show-text="{{ $slide->show_overlay_text ? '1' : '0' }}" data-show-card="{{ $slide->show_featured_card ? '1' : '0' }}">
                            <p class="eyebrow"><span></span> {{ $slide->eyebrow ?: 'Viajes pensados para ti' }}</p>
                            <h1>{!! nl2br(e($slide->title)) !!}</h1>
                            @if ($slide->subtitle)
                                <p class="hero-copy">{{ $slide->subtitle }}</p>
                            @endif
                            <div class="hero-actions">
                                @if ($slide->button_text)
                                    <a class="button button-light" href="{{ $slide->button_url ?: '#viajes' }}">{{ $slide->button_text }} <span aria-hidden="true">→</span></a>
                                @endif
                                <a class="hero-secondary-link" href="{{ route('contact') }}">Planear con {{ $siteSettings->site_name }} <span aria-hidden="true">↗</span></a>
                            </div>
                        </article>
                    @endforeach
                    @if ($heroSlides->count() > 1)
                        <div class="hero-slider-controls" aria-label="Seleccionar banner">
                            @foreach ($heroSlides as $slide)
                                <button type="button" class="{{ $loop->first ? 'is-active' : '' }}" data-hero-dot aria-label="Mostrar banner {{ $loop->iteration }}" aria-current="{{ $loop->first ? 'true' : 'false' }}"></button>
                            @endforeach
                        </div>
                    @endif
                @else
                    <p class="eyebrow"><span></span> Viajes pensados para ti</p>
                    <h1>Viaja lejos.<br><em>Siéntete acompañado.</em></h1>
                    <p class="hero-copy">Descubre destinos y paquetes para explorar a tu manera. Cuéntanos qué imaginas y empieza a planear tu próxima historia.</p>
                    <div class="hero-actions">
                        <a class="button button-light" href="#viajes">Explorar viajes <span aria-hidden="true">→</span></a>
                        <a class="hero-secondary-link" href="{{ route('contact') }}">Planear con {{ $siteSettings->site_name }} <span aria-hidden="true">↗</span></a>
                    </div>
                @endif
                <div class="hero-proof" aria-label="Información para planear">
                    <span><strong>01</strong> Precios y detalles claros</span>
                    <span><strong>02</strong> Solicitud sin compromiso</span>
                </div>
            </div>

            <aside class="hero-trip-card {{ $hasVisibleFeaturedCard ? '' : 'is-hidden-by-setting' }}" id="hero-trip-card" aria-label="Paquete recomendado" data-hero-card>
                <p class="trip-card-eyebrow"><span aria-hidden="true">✦</span> Un viaje para inspirarte</p>
                @if ($featuredPackage)
                    <h2>{{ $featuredPackage->name }}</h2>
                    <p class="trip-card-location">
                        {{ $featuredPackage->destination?->name ?? 'Viaje '.$siteSettings->site_name }}@if ($featuredPackage->destination && $featuredPackage->destination->country !== $featuredPackage->destination->name){{ ', '.$featuredPackage->destination->country }}@endif
                        <span aria-hidden="true">·</span> {{ $featuredPackage->duration_days }} días
                    </p>
                    <a class="trip-card-link" href="{{ route('packages.show', ['package' => $featuredPackage->slug]) }}">
                        Descubrir este viaje <span aria-hidden="true">→</span>
                    </a>
                @else
                    <h2>Tu próxima historia empieza aquí.</h2>
                    <p class="trip-card-location">Cuéntanos qué destino tienes en mente.</p>
                    <a class="trip-card-link" href="{{ route('contact') }}">
                        Hablemos de tu viaje <span aria-hidden="true">→</span>
                    </a>
                @endif
            </aside>
        </div>
    </header>

    <main id="main-content">
        <section class="search-wrap container" id="buscar" aria-labelledby="search-title">
            <div class="search-heading">
                <div>
                    <p class="eyebrow dark"><span></span> El siguiente paso es tuyo</p>
                    <h2 id="search-title">Planea tu <em>escapada</em></h2>
                </div>
                <p>Cuéntanos qué tienes en mente y empieza a imaginarlo.</p>
            </div>
            <form class="search-card" action="{{ route('home') }}#viajes" method="get">
                <label>
                    <span>¿A dónde quieres ir?</span>
                    <input class="min-w-0" type="text" name="destino" value="{{ request('destino') }}" placeholder="Destino o país">
                </label>
                <label>
                    <span>Fecha de salida</span>
                    <input class="min-w-0" type="date" name="fecha" value="{{ request('fecha') }}" min="{{ now()->toDateString() }}" aria-label="Fecha del viaje">
                </label>
                <label>
                    <span>¿Cuántas personas?</span>
                    <select class="min-w-0" name="viajeros" aria-label="Cantidad de viajeros">
                        @foreach ([1, 2, 3, 4] as $travelerCount)
                            <option value="{{ $travelerCount }}" @selected((int) request('viajeros', 2) === $travelerCount)>
                                {{ $travelerCount === 4 ? '4+ viajeros' : $travelerCount.' '.($travelerCount === 1 ? 'viajero' : 'viajeros') }}
                            </option>
                        @endforeach
                    </select>
                </label>
                <button type="submit" aria-label="Buscar viajes">
                    <span>Buscar viajes</span>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6"/><path d="m16 16 4 4"/></svg>
                </button>
            </form>
        </section>

        <section class="latest-trips section container" id="viajes" aria-labelledby="latest-trips-title">
            <header class="latest-trips-heading">
                <h2 id="latest-trips-title">Una selección de nuestros últimos viajes</h2>
                <p>Descubre experiencias únicas en el corazón del Imperio Inca.</p>
            </header>
            <div class="latest-trip-grid">
                @forelse ($packages as $package)
                    @php($whatsappReservationUrl = $package->whatsappReservationUrl($siteSettings->whatsapp_url))
                    <article class="latest-trip-card">
                        <a class="latest-trip-image" href="{{ route('packages.show', ['package' => $package->slug]) }}" aria-label="Ver detalles de {{ $package->name }}">
                            <img src="{{ $package->resolvedFeaturedImageUrl() ?: $package->destination?->featured_image ?: 'https://images.unsplash.com/photo-1526392060635-9d6019884377?auto=format&fit=crop&w=900&q=85' }}" alt="{{ $package->name }}" loading="lazy">
                        </a>
                        <div class="latest-trip-content">
                            <h3><a href="{{ route('packages.show', ['package' => $package->slug]) }}">{{ $package->name }}</a></h3>
                            <div class="latest-trip-facts" aria-label="Detalles del viaje">
                                <span><span aria-hidden="true">◷</span> {{ $package->duration_days }} {{ $package->duration_days === 1 ? 'día' : 'días' }}</span>
                                @if ($package->max_travelers)
                                    <span><span aria-hidden="true">♙</span> Hasta {{ $package->max_travelers }} personas</span>
                                @endif
                                @if ($package->destination)
                                    <span><span aria-hidden="true">⌖</span> {{ $package->destination->country }}</span>
                                @endif
                            </div>
                            <p class="latest-trip-description">{{ $package->summary ?: $package->description ?: 'Consulta los detalles de este viaje con nuestro equipo.' }}</p>
                            <footer class="latest-trip-footer">
                                @if ($whatsappReservationUrl)
                                    <a class="latest-trip-reserve" href="{{ $whatsappReservationUrl }}" target="_blank" rel="noopener noreferrer">Reservar por WhatsApp</a>
                                @else
                                    <a class="latest-trip-reserve" href="{{ route('reservations.create', ['paquete' => $package->id]) }}">Solicitar reserva</a>
                                @endif
                            </footer>
                        </div>
                    </article>
                @empty
                    <p class="latest-trips-empty">No encontramos viajes para esa búsqueda. Prueba otro destino.</p>
                @endforelse
            </div>
        </section>

        <section class="experiences section" id="experiencias">
            <div class="container experience-layout">
                <div class="experience-image">
                    <img src="https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1200&q=85" alt="Senderista en las montañas" loading="lazy">
                </div>
                <div class="experience-copy">
                    <p class="eyebrow dark"><span></span> Viajes con sentido</p>
                    <h2>Más que visitar,<br><em>queremos vivirlo</em></h2>
                    <p>Creemos que viajar transforma. Diseñamos rutas cercanas y responsables que conectan con las comunidades locales y respetan cada destino.</p>
                    <a class="button button-dark" href="{{ route('reservations.create') }}">Planea tu experiencia <span>→</span></a>
                </div>
            </div>
            @if ($experiences->isNotEmpty())
                <div class="container experience-grid" aria-label="Experiencias disponibles">
                    @foreach ($experiences as $experience)
                        <article class="experience-card">
                            <div class="experience-card-image">
                                <img src="{{ $experience->featured_image ?: 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=900&q=85' }}" alt="{{ $experience->name }}" loading="lazy">
                                @if ($experience->is_featured)
                                    <span>Destacada</span>
                                @endif
                            </div>
                            <div class="experience-card-content">
                                <p>{{ $experience->destination?->name ?? 'Experiencia '.$siteSettings->site_name }}{{ $experience->destination && $experience->destination->country !== $experience->destination->name ? ', '.$experience->destination->country : '' }}</p>
                                <h3>{{ $experience->name }}</h3>
                                @if ($experience->description)
                                    <p class="experience-description">{{ $experience->description }}</p>
                                @endif
                                <div class="experience-card-meta">
                                    <span>{{ $experience->duration_minutes ? number_format($experience->duration_minutes / 60, 1).' horas' : 'Duración flexible' }}</span>
                                    <strong>{{ $experience->price !== null ? '$'.number_format((float) $experience->price, 0).' USD' : 'Consultar' }}</strong>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>

        <section class="testimonials section container" id="testimonios" aria-labelledby="testimonials-title">
            <div class="section-heading">
                <div>
                    <p class="eyebrow dark"><span></span> Historias de viajeros</p>
                    <h2 id="testimonials-title">Lo cuentan <em>ellos</em></h2>
                </div>
            </div>
            <div class="testimonial-grid">
                @forelse ($testimonials as $testimonial)
                    <article class="testimonial-card">
                        <p class="testimonial-rating" aria-label="Calificación {{ $testimonial->rating }} de 5">{{ str_repeat('★', $testimonial->rating) }}{{ str_repeat('☆', 5 - $testimonial->rating) }}</p>
                        <blockquote>{{ $testimonial->comment }}</blockquote>
                        <div class="testimonial-author">
                            @if ($testimonial->customer_photo)
                                <img src="{{ $testimonial->customer_photo }}" alt="" loading="lazy">
                            @endif
                            <div>
                                <strong>{{ $testimonial->customer_name }}</strong>
                                @if ($testimonial->customer_role)
                                    <span>{{ $testimonial->customer_role }}</span>
                                @endif
                            </div>
                        </div>
                    </article>
                @empty
                    <p class="testimonial-empty">Pronto compartiremos aquí las experiencias de nuestros viajeros.</p>
                @endforelse
            </div>
        </section>

        <section class="promise container section" id="por-que-andeana" aria-labelledby="promise-title">
            <p class="promise-kicker">{{ $siteSettings->site_name }}, tu compañía de viaje</p>
            <div class="promise-grid">
                <h2 id="promise-title">Viaja a tu manera.<br><em>Descubre con confianza.</em></h2>
                <div class="promise-list">
                    <div><span>01</span><p><strong>Rutas a tu medida</strong>Opciones para distintos intereses y ritmos.</p></div>
                    <div><span>02</span><p><strong>Perspectiva local</strong>Experiencias que conectan con las comunidades de cada destino.</p></div>
                    <div><span>03</span><p><strong>Información clara</strong>Consulta duración, precio y detalles antes de solicitar.</p></div>
                    <div><span>04</span><p><strong>Viaje responsable</strong>Decisiones que respetan la cultura y la naturaleza.</p></div>
                </div>
            </div>
        </section>

        <section class="faq section" id="preguntas" aria-labelledby="faq-title">
            <div class="container faq-layout">
                <div>
                    <p class="eyebrow dark"><span></span> Antes de salir</p>
                    <h2 id="faq-title">Preguntas <em>frecuentes</em></h2>
                    <p>¿Te queda alguna duda? <a href="{{ route('contact') }}">Escríbenos y te ayudamos.</a></p>
                </div>
                <div class="faq-list">
                    @foreach ([
                        ['¿La solicitud confirma mi reserva?', 'No. Al enviar el formulario se registra una solicitud pendiente; el equipo debe revisar los detalles contigo.'],
                        ['¿Qué incluye el precio del paquete?', 'Cada paquete puede tener condiciones distintas. Revisa su descripción y consulta con el equipo cualquier detalle antes de reservar.'],
                        ['¿Puedo viajar con más personas de las indicadas?', 'La disponibilidad depende del límite de viajeros configurado para cada paquete. Si tu grupo es más grande, contáctanos antes de enviar la solicitud.'],
                        ['¿Cómo puedo pedir un viaje personalizado?', 'Escríbenos desde la página de contacto con el destino y tus preferencias para conversar sobre opciones.'],
                    ] as [$question, $answer])
                        <details>
                            <summary>{{ $question }}</summary>
                            <p>{{ $answer }}</p>
                        </details>
                    @endforeach
                </div>
            </div>
        </section>

    </main>

@endsection
