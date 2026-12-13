@extends('layouts.public')

@section('title', 'Contacto | '.$siteSettings->site_name)
@section('meta_description', 'Comparte con '.$siteSettings->site_name.' tu idea de viaje y consulta las opciones disponibles.')

@section('content')
    <header class="page-hero page-hero-short">
        @include('partials.public-navigation')
        <div class="container page-hero-content">
            <p class="eyebrow"><span></span> Estamos para ayudarte</p>
            <h1>Hablemos de<br><em>tu próximo viaje.</em></h1>
        </div>
    </header>

    <main class="container section contact-page" id="main-content">
        <div class="contact-intro">
            <p class="eyebrow dark"><span></span> Cuéntanos tu idea</p>
            <h2>Lo planeamos <em>contigo.</em></h2>
            <p>Déjanos tus datos y una nota sobre lo que buscas. Tu mensaje quedará registrado para que el equipo pueda revisarlo.</p>
            @if ($siteSettings->contact_email || $siteSettings->contact_phone || $siteSettings->contact_address)
                <address class="contact-details">
                    @if ($siteSettings->contact_email)
                        <a href="mailto:{{ $siteSettings->contact_email }}"><strong>Correo</strong><span>{{ $siteSettings->contact_email }}</span></a>
                    @endif
                    @if ($siteSettings->contact_phone)
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $siteSettings->contact_phone) }}"><strong>Teléfono</strong><span>{{ $siteSettings->contact_phone }}</span></a>
                    @endif
                    @if ($siteSettings->contact_address)
                        <span><strong>Dirección</strong><span>{{ $siteSettings->contact_address }}</span></span>
                    @endif
                </address>
            @endif
        </div>
        <form class="contact-form" method="POST" action="{{ route('contact-page.store') }}">
            @csrf
            <div class="form-grid">
                <label>Nombre
                    <input name="name" value="{{ old('name') }}" required maxlength="255" autocomplete="name">
                    @error('name') <span class="form-error">{{ $message }}</span> @enderror
                </label>
                <label>Correo electrónico
                    <input type="email" name="email" value="{{ old('email') }}" required maxlength="255" autocomplete="email">
                    @error('email') <span class="form-error">{{ $message }}</span> @enderror
                </label>
                <label>Teléfono (opcional)
                    <input type="tel" name="phone" value="{{ old('phone') }}" maxlength="255" autocomplete="tel">
                    @error('phone') <span class="form-error">{{ $message }}</span> @enderror
                </label>
                <label>Asunto (opcional)
                    <input name="subject" value="{{ old('subject') }}" maxlength="255">
                    @error('subject') <span class="form-error">{{ $message }}</span> @enderror
                </label>
                <label class="form-full">¿Qué viaje tienes en mente?
                    <textarea name="message" rows="5" required>{{ old('message') }}</textarea>
                    @error('message') <span class="form-error">{{ $message }}</span> @enderror
                </label>
            </div>
            <button class="button button-pink" type="submit">Enviar mensaje <span>→</span></button>
        </form>
    </main>
@endsection
