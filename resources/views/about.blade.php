@extends('layouts.public')

@section('title', 'Nosotros | '.$siteSettings->site_name)
@section('meta_description', 'Conoce la historia, misión y visión de '.$siteSettings->site_name.', una agencia de turismo de aventura en Ayacucho.')

@section('content')
    <header class="page-hero about-hero">
        @include('partials.public-navigation')
        <div class="container page-hero-content about-hero-content">
            <div class="about-hero-copy">
                <p class="eyebrow"><span></span> Ayacucho, Perú</p>
                <h1>Aventura para descubrir <em>lo nuestro.</em></h1>
                <p>Hace tres años comenzamos a explorar los rincones menos conocidos de nuestra tierra. Hoy seguimos creando experiencias auténticas, con respeto por la naturaleza y las comunidades que nos reciben.</p>
                <div class="about-hero-actions">
                    <a class="button button-light" href="{{ route('packages.index') }}">Conoce nuestros viajes <span>→</span></a>
                    <a class="about-hero-link" href="#quienes-somos">Nuestra historia <span>↓</span></a>
                </div>
            </div>
            <figure class="about-landscape">
                <img src="{{ asset('img/JOSE.jpeg') }}" alt="Arquitectura histórica y paisaje andino de Ayacucho" fetchpriority="high">
                <figcaption class="about-landscape-note"><span>✦</span> Ayacucho, tierra de aventura</figcaption>
            </figure>
        </div>
    </header>

    <main class="container section about-page" id="main-content">
        <section class="about-story" id="quienes-somos" aria-labelledby="about-story-title">
            <figure class="about-story-image">
                <img src="{{ asset('img/PSPI.jpeg') }}" alt="Viajero explorando un paisaje rocoso de Ayacucho" loading="lazy">
                <figcaption>Exploramos más allá de las rutas convencionales</figcaption>
            </figure>
            <div class="about-story-copy">
                <p class="eyebrow dark"><span></span> Nuestra historia</p>
                <h2 id="about-story-title">Quiénes <em>somos</em></h2>
                <p>Somos una agencia de turismo en Ayacucho con tres años de trayectoria, nacida del espíritu aventurero de un grupo de personas apasionadas por explorar lo desconocido y descubrir cada rincón de nuestra tierra.</p>
                <p>Más allá de hacer rutas convencionales, nos dedicamos a revelar y promover destinos turísticos poco conocidos de Ayacucho, conectando a los viajeros con paisajes auténticos, experiencias genuinas y el verdadero rostro de nuestra región.</p>
            </div>
        </section>

        <section class="about-purpose-section" aria-label="Misión y visión">
            <article class="about-purpose-card">
                <figure class="about-purpose-image">
                    <img src="{{ asset('img/TENGOHAMBRE.jpeg') }}" alt="Cascadas y rutas naturales de los destinos de Ayacucho" loading="lazy">
                </figure>
                <div class="about-purpose-copy">
                    <p class="eyebrow dark"><span></span> Lo que nos mueve</p>
                    <h2>Misión</h2>
                    <p>Diseñar y operar experiencias de aventura en destinos emergentes y poco explorados de Ayacucho, fomentando en cada salida un turismo responsable basado en el cuidado ambiental —sin dejar rastro ni ensuciar— y en el consumo local que fortalezca directamente a las comunidades y emprendedores de cada zona visitada.</p>
                </div>
            </article>

            <article class="about-purpose-card about-purpose-card-reverse">
                <figure class="about-purpose-image">
                    <img src="{{ asset('img/WhatsApp%20Image%202026-11-25%20at%2011.02.03%20AM.jpeg') }}" alt="Monumento en el paisaje andino de Ayacucho" loading="lazy">
                </figure>
                <div class="about-purpose-copy">
                    <p class="eyebrow dark"><span></span> Hacia dónde vamos</p>
                    <h2>Visión</h2>
                    <p>Consolidarnos como la agencia referente en turismo de aventura y exploración responsable en Ayacucho, reconocida por dar a conocer nuevos atractivos de la región y por impulsar una cultura viajera que proteja el entorno natural y genere un impacto positivo y sostenible en las economías locales.</p>
                </div>
            </article>
        </section>

        <section class="about-commitments" aria-label="Nuestros compromisos">
            <div>
                <span>01</span>
                <h3>Cuidar el entorno</h3>
                <p>Viajamos sin dejar rastro y respetamos cada espacio natural.</p>
            </div>
            <div>
                <span>02</span>
                <h3>Valorar lo local</h3>
                <p>Apoyamos a las comunidades y emprendedores de cada destino.</p>
            </div>
            <div>
                <span>03</span>
                <h3>Explorar con respeto</h3>
                <p>Compartimos destinos auténticos con responsabilidad y cuidado.</p>
            </div>
        </section>

        <section class="about-callout">
            <p class="eyebrow"><span></span> Tu próxima aventura empieza aquí</p>
            <h2>Descubre una Ayacucho <em>por explorar.</em></h2>
            <div class="about-callout-actions">
                <a class="button button-light" href="{{ route('packages.index') }}">Ver viajes <span>→</span></a>
                <a class="about-callout-link" href="{{ route('contact') }}">Conversemos</a>
            </div>
        </section>
    </main>
@endsection
