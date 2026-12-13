@extends('admin.layout')

@section('title', 'Banners promocionales')

@section('content')
    <div class="admin-page-heading">
        <div>
            <p class="admin-page-kicker">Página principal</p>
            <h1>Listado de banners promocionales</h1>
            <p>Administra las imágenes, los títulos y los enlaces del carrusel de inicio.</p>
        </div>
        <a class="admin-primary-button" href="{{ route('admin.hero-slides.create') }}"><span aria-hidden="true">＋</span> Crear nuevo banner</a>
    </div>

    <section class="admin-table-panel" aria-labelledby="published-banners-title">
        <div class="admin-panel-heading">
            <div>
                <h2 id="published-banners-title">Banners promocionales</h2>
                <p>{{ $slides->total() }} {{ $slides->total() === 1 ? 'banner registrado' : 'banners registrados' }}</p>
            </div>
        </div>

        <form class="admin-search-form" method="GET" action="{{ route('admin.hero-slides.index') }}">
            <label class="sr-only" for="banner-search">Buscar por nombre</label>
            <input id="banner-search" type="search" name="buscar" value="{{ $search }}" placeholder="Buscar por nombre...">
            <button type="submit"><span aria-hidden="true">⌕</span> Buscar</button>
            @if ($search !== '')
                <a class="admin-clear-search" href="{{ route('admin.hero-slides.index') }}">Limpiar</a>
            @endif
        </form>

        <div class="admin-table-scroll">
            <table class="admin-data-table">
                <thead>
                    <tr>
                        <th scope="col">N.º</th>
                        <th scope="col">Banner</th>
                        <th scope="col">Nombre del banner</th>
                        <th scope="col">Enlace</th>
                        <th scope="col">Orden</th>
                        <th scope="col">Publicación</th>
                        <th scope="col">Estado admin</th>
                        <th scope="col">Estado visual</th>
                        <th scope="col">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($slides as $slide)
                        <tr>
                            <td class="admin-table-number">{{ $slides->firstItem() + $loop->index }}</td>
                            <td>
                                <img class="admin-banner-thumbnail" src="{{ $slide->resolvedImageUrl() }}" alt="Vista previa de {{ $slide->title }}" loading="lazy">
                            </td>
                            <td>
                                <strong class="admin-table-title">{{ $slide->title }}</strong>
                                @if ($slide->eyebrow)
                                    <span class="admin-table-subtitle">{{ $slide->eyebrow }}</span>
                                @endif
                            </td>
                            <td>
                                @if ($slide->button_url)
                                    <span class="admin-table-muted">{{ $slide->button_url }}</span>
                                @else
                                    <span class="admin-table-muted">Ninguno</span>
                                @endif
                            </td>
                            <td><span class="admin-order-badge">{{ $slide->sort_order }}</span></td>
                            <td><span class="admin-publication-badge">Inmediata</span></td>
                            <td>
                                <span class="admin-state-badge {{ $slide->is_published ? 'is-published' : 'is-draft' }}">
                                    {{ $slide->is_published ? 'Activo' : 'Inactivo' }}
                                </span>
                            </td>
                            <td>
                                <span class="admin-visibility-badge {{ $slide->is_published ? 'is-visible' : 'is-hidden' }}">
                                    <span aria-hidden="true">{{ $slide->is_published ? '●' : '○' }}</span>
                                    {{ $slide->is_published ? 'Visible' : 'Oculto' }}
                                </span>
                            </td>
                            <td>
                                <div class="admin-row-actions">
                                    <a class="admin-action-button is-view" href="{{ route('home', ['banner' => $slide->id]).'#inicio' }}" target="_blank" rel="noopener">Ver</a>
                                    <a class="admin-action-button is-edit" href="{{ route('admin.hero-slides.edit', $slide) }}">Editar</a>
                                    <form method="POST" action="{{ route('admin.hero-slides.destroy', $slide) }}" onsubmit="return confirm('¿Eliminar este banner?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="admin-action-button is-delete" type="submit">Eliminar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="admin-table-empty" colspan="9">
                                <strong>{{ $search !== '' ? 'No encontramos banners con esa búsqueda.' : 'Todavía no hay banners.' }}</strong>
                                <span>{{ $search !== '' ? 'Prueba con otro nombre o limpia la búsqueda.' : 'Crea un banner para que aparezca en la página principal.' }}</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($slides->hasPages())
            <div class="admin-pagination">{{ $slides->links() }}</div>
        @endif
    </section>
@endsection
