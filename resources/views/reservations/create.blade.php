@extends('layouts.public')

@section('title', 'Solicitar una reserva | '.$siteSettings->site_name)
@section('meta_description', 'Cuéntanos qué viaje te interesa y solicita una reserva con '.$siteSettings->site_name.'.')
@section('robots', 'noindex,follow')

@section('content')
    <header class="page-hero page-hero-short">
        @include('partials.public-navigation')
        <div class="container page-hero-content">
            <p class="eyebrow"><span></span> Tu próxima aventura</p>
            <h1>Solicita una <em>reserva.</em></h1>
            <p>Completa tus datos y el equipo se pondrá en contacto contigo para revisar la solicitud.</p>
        </div>
    </header>

    <main class="container section reservation-page" id="main-content">
        @if ($packages->isEmpty())
            <p class="catalog-empty">Todavía no hay paquetes disponibles para reservar.</p>
        @endif

        <form class="contact-form" method="POST" action="{{ route('reservations.store') }}">
            @csrf
            <div class="form-grid">
                <label>Paquete
                    <select id="package_id" name="package_id" required>
                        <option value="">Elige un viaje</option>
                        @foreach ($packages as $package)
                            <option value="{{ $package->id }}" data-price="{{ $package->price }}" data-max-travelers="{{ $package->max_travelers ?? '' }}" @selected(old('package_id', request('paquete')) == $package->id)>
                                {{ $package->name }}@if ($package->destination && $package->destination->name !== $package->name) — {{ $package->destination->name }}@endif · ${{ number_format((float) $package->price, 2) }} USD
                            </option>
                        @endforeach
                    </select>
                    @error('package_id') <span class="form-error">{{ $message }}</span> @enderror
                </label>
                <label>Nombre
                    <input name="customer_name" value="{{ old('customer_name') }}" required maxlength="255" autocomplete="name">
                    @error('customer_name') <span class="form-error">{{ $message }}</span> @enderror
                </label>
                <label>Correo electrónico
                    <input type="email" name="customer_email" value="{{ old('customer_email') }}" required maxlength="255" autocomplete="email">
                    @error('customer_email') <span class="form-error">{{ $message }}</span> @enderror
                </label>
                <label>Teléfono
                    <input type="tel" name="customer_phone" value="{{ old('customer_phone') }}" required maxlength="255" autocomplete="tel">
                    @error('customer_phone') <span class="form-error">{{ $message }}</span> @enderror
                </label>
                <label>Fecha de viaje
                    <input type="date" name="travel_date" value="{{ old('travel_date', request('fecha')) }}" min="{{ now()->toDateString() }}" required>
                    @error('travel_date') <span class="form-error">{{ $message }}</span> @enderror
                </label>
                <label>Viajeros
                    <input id="travelers" type="number" name="travelers" min="1" max="1000" value="{{ old('travelers', request('viajeros', 2)) }}" required>
                    @error('travelers') <span class="form-error">{{ $message }}</span> @enderror
                </label>
                <label class="form-full">Notas (opcional)
                    <textarea name="notes" rows="4" maxlength="5000">{{ old('notes') }}</textarea>
                    @error('notes') <span class="form-error">{{ $message }}</span> @enderror
                </label>
            </div>

            <p class="reservation-estimate" id="reservation-estimate" role="status" aria-live="polite">
                Elige un paquete para calcular el total estimado en USD.
            </p>
            <button class="button button-pink" type="submit" @disabled($packages->isEmpty())>Enviar solicitud <span>→</span></button>
        </form>
    </main>
@endsection
