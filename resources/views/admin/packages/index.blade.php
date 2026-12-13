@extends('admin.layout')

@section('title', 'Viajes de la portada')

@section('content')
    <div class="admin-page-heading">
        <div>
            <p class="admin-page-kicker">Contenido de portada</p>
            <h1>Viajes</h1>
            <p>Administra las fotos, textos, duración, precio y publicación de las tarjetas visibles para tus clientes.</p>
        </div>
        <a class="admin-primary-button" href="{{ route('admin.packages.create') }}"><span aria-hidden="true">＋</span> Agregar viaje</a>
    </div>

    <section class="admin-table-panel" aria-labelledby="admin-packages-title">
        <div class="admin-panel-heading">
            <div>
                <h2 id="admin-packages-title">Tarjetas de viajes</h2>
                <p>{{ $packages->total() }} {{ $packages->total() === 1 ? 'viaje registrado' : 'viajes registrados' }} · Se muestran los seis más recientes publicados en la portada</p>
            </div>
        </div>

        <div class="admin-table-scroll">
            <table class="admin-data-table admin-packages-table">
                <thead>
                <tr>
                        <th scope="col">Imagen</th>
                        <th scope="col">Viaje</th>
                        <th scope="col">Destino</th>
                        <th scope="col">Precio</th>
                        <th scope="col">Publicación</th>
                        <th scope="col">Acciones</th>
                </tr>
                </thead>
                <tbody>
                    @forelse ($packages as $package)
                        <tr>
                            <td>
                                @if ($package->resolvedFeaturedImageUrl() || $package->destination?->featured_image)
                                    <img class="admin-package-thumbnail" src="{{ $package->resolvedFeaturedImageUrl() ?: $package->destination?->featured_image }}" alt="Imagen de {{ $package->name }}" loading="lazy">
                                @else
                                    <span class="admin-table-muted">Sin imagen propia</span>
                                @endif
                            </td>
                            <td>
                                <strong class="admin-table-title">{{ $package->name }}</strong>
                                <span class="admin-table-subtitle">
                                    {{ $package->duration_days }} {{ $package->duration_days === 1 ? 'día' : 'días' }}
                                    @if ($package->max_travelers)
                                        · Hasta {{ $package->max_travelers }} viajeros
                                    @endif
                                </span>
                            </td>
                            <td>{{ $package->destination?->name ?? 'Sin destino' }}</td>
                            <td><strong>${{ number_format((float) $package->price, 2) }}</strong><span class="admin-table-subtitle">USD</span></td>
                            <td>
                                <span class="admin-state-badge {{ $package->is_published ? 'is-published' : 'is-draft' }}">
                                    {{ $package->is_published ? 'Publicado' : 'Borrador' }}
                                </span>
                            </td>
                            <td>
                                <div class="admin-row-actions">
                                    @if ($package->is_published)
                                        <a class="admin-action-button is-view" href="{{ route('packages.show', ['package' => $package->slug]) }}" target="_blank" rel="noopener">Ver</a>
                                    @endif
                                    <a class="admin-action-button is-edit" href="{{ route('admin.packages.edit', $package) }}">Editar</a>
                                    <form method="POST" action="{{ route('admin.packages.destroy', $package) }}" onsubmit="return confirm('¿Eliminar este viaje?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="admin-action-button is-delete" type="submit">Eliminar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="admin-table-empty" colspan="6">
                                <strong>Todavía no hay viajes.</strong>
                                <span>Agrega y publica un paquete para que aparezca en la portada.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($packages->hasPages())
            <div class="admin-pagination">{{ $packages->links() }}</div>
        @endif
    </section>
@endsection
