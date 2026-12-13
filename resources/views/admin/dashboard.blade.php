@extends('admin.layout')

@section('title', 'Panel')

@section('content')
    <section class="flex flex-col gap-6 rounded-2xl bg-gradient-to-br from-emerald-950 via-emerald-900 to-teal-900 p-6 shadow-lg sm:flex-row sm:items-end sm:justify-between sm:p-8" aria-labelledby="admin-dashboard-title">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-emerald-200">{{ $siteSettings->site_name }} · Administración</p>
            <h1 class="mt-3 text-3xl font-semibold text-white sm:text-4xl" id="admin-dashboard-title">Panel de administración</h1>
            <p class="mt-3 max-w-2xl text-sm leading-6 text-emerald-100">Revisa tus solicitudes y administra el contenido de tu sitio desde un solo lugar.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a class="rounded-lg bg-white px-4 py-2.5 text-sm font-semibold text-emerald-950 transition hover:bg-emerald-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white" href="{{ route('admin.destinations.create') }}">Agregar destino</a>
            <a class="rounded-lg border border-emerald-100 bg-emerald-100 px-4 py-2.5 text-sm font-semibold text-emerald-950 transition hover:bg-emerald-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white" href="{{ route('admin.packages.create') }}">Crear paquete</a>
            <a class="rounded-lg border border-emerald-300 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white" href="{{ route('admin.hero-slides.index') }}">Administrar banners</a>
        </div>
    </section>

    <section class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-3" aria-label="Indicadores del panel">
        @foreach ([
            ['Destinos', $destinationCount, route('admin.destinations.index'), 'Gestiona los lugares de viaje.', 'border-l-emerald-600'],
            ['Experiencias', $experienceCount, route('admin.experiences.index'), 'Administra actividades y recorridos.', 'border-l-teal-600'],
            ['Paquetes', $packageCount, route('admin.packages.index'), 'Organiza tus ofertas de viaje.', 'border-l-sky-600'],
            ['Testimonios', $testimonialCount, route('admin.testimonials.index'), 'Publica opiniones de viajeros.', 'border-l-violet-600'],
            ['Reservas pendientes', $pendingReservationCount, route('admin.reservations.index'), 'Solicitudes que requieren seguimiento.', 'border-l-amber-500'],
            ['Mensajes nuevos', $newMessageCount, route('admin.messages.index'), 'Consultas por revisar.', 'border-l-rose-500'],
        ] as [$label, $count, $url, $description, $accentClass])
            <a class="group rounded-xl border border-l-4 border-slate-200 {{ $accentClass }} bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700" href="{{ $url }}">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-sm font-semibold text-slate-700">{{ $label }}</p>
                        <p class="mt-3 text-3xl font-semibold text-emerald-950">{{ number_format($count) }}</p>
                    </div>
                    <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600">Ver</span>
                </div>
                <p class="mt-3 text-sm text-slate-500">{{ $description }}</p>
            </a>
        @endforeach
    </section>

    <section class="mt-8 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6" aria-labelledby="recent-reservations-title">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wider text-emerald-800">Actividad</p>
                <h2 class="mt-1 text-xl font-semibold" id="recent-reservations-title">Reservas recientes</h2>
            </div>
            <a class="rounded-lg px-3 py-2 text-sm font-semibold text-emerald-800 transition hover:bg-emerald-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700" href="{{ route('admin.reservations.index') }}">Ver todas las reservas</a>
        </div>

        @if ($latestReservations->isEmpty())
            <div class="mt-5 rounded-xl border border-dashed border-slate-300 bg-slate-50 px-5 py-10 text-center">
                <p class="font-semibold text-slate-800">Aún no tienes reservas</p>
                <p class="mt-2 text-sm text-slate-600">Cuando un viajero envíe una solicitud, aparecerá aquí para que puedas darle seguimiento.</p>
            </div>
        @else
            <div class="mt-5 overflow-x-auto rounded-xl border border-slate-200">
                <table class="w-full min-w-[640px] text-left text-sm">
                    <thead class="bg-slate-50 text-slate-600">
                        <tr>
                            <th class="px-4 py-3 font-medium">Cliente</th>
                            <th class="px-4 py-3 font-medium">Paquete</th>
                            <th class="px-4 py-3 font-medium">Fecha de viaje</th>
                            <th class="px-4 py-3 font-medium">Estado</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($latestReservations as $reservation)
                            @php
                                $statusDetails = match ($reservation->status) {
                                    'pending' => ['Pendiente', 'bg-amber-100 text-amber-900'],
                                    'confirmed' => ['Confirmada', 'bg-emerald-100 text-emerald-900'],
                                    'cancelled' => ['Cancelada', 'bg-rose-100 text-rose-900'],
                                    'completed' => ['Completada', 'bg-sky-100 text-sky-900'],
                                    default => [ucfirst($reservation->status), 'bg-slate-100 text-slate-700'],
                                };
                            @endphp
                            <tr class="transition hover:bg-slate-50">
                                <td class="px-4 py-3 font-medium text-slate-900">{{ $reservation->customer_name }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $reservation->package?->name ?? 'Paquete eliminado' }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $reservation->travel_date->format('d/m/Y') }}</td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusDetails[1] }}">{{ $statusDetails[0] }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
