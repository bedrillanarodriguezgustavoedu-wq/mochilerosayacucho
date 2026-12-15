@extends('admin.layout')

@section('title', $slide->exists ? 'Editar banner' : 'Nuevo banner')

@section('content')
    <div class="mx-auto max-w-3xl">
        <a class="text-sm text-emerald-800 underline" href="{{ route('admin.hero-slides.index') }}">← Volver a banners</a>
        <h1 class="mt-3 text-3xl font-semibold">{{ $slide->exists ? 'Editar banner' : 'Agregar banner' }}</h1>
        <p class="mt-2 text-sm text-slate-600">Los banners publicados se muestran automáticamente en el inicio.</p>

        <form class="mt-6 grid gap-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm" method="POST" action="{{ $slide->exists ? route('admin.hero-slides.update', $slide) : route('admin.hero-slides.store') }}" enctype="multipart/form-data">
            @csrf
            @if ($slide->exists)
                @method('PUT')
            @endif

            @if ($slide->resolvedImageUrl())
                <div class="grid gap-2">
                    <span class="text-sm font-medium">Vista previa de la imagen</span>
                    <img class="max-h-64 w-full rounded-lg object-cover" src="{{ $slide->resolvedImageUrl() }}" alt="Imagen actual del banner {{ $slide->title }}">
                </div>
            @endif

            <label class="grid gap-2 text-sm font-medium">
                Subir imagen desde tu equipo
                <input class="rounded-lg border border-slate-300 px-3 py-2.5" type="file" name="image_file" accept=".jpg,.jpeg,.png,.webp">
                <small class="font-normal text-slate-600">JPG, PNG o WebP; máximo 10 MB. Si subes un archivo, reemplazará la imagen actual.</small>
                @error('image_file') <span class="text-sm text-red-700">{{ $message }}</span> @enderror
            </label>

            <label class="grid gap-2 text-sm font-medium">
                O usar imagen del banner (URL)
                <input class="rounded-lg border border-slate-300 px-3 py-2.5" type="url" name="image_url" value="{{ old('image_url', $slide->image_path ? '' : $slide->image_url) }}" placeholder="https://...">
                @error('image_url') <span class="text-sm text-red-700">{{ $message }}</span> @enderror
            </label>

            <label class="grid gap-2 text-sm font-medium">
                Etiqueta superior
                <input class="rounded-lg border border-slate-300 px-3 py-2.5" name="eyebrow" value="{{ old('eyebrow', $slide->eyebrow) }}" maxlength="255" placeholder="Viajes pensados para ti">
                @error('eyebrow') <span class="text-sm text-red-700">{{ $message }}</span> @enderror
            </label>

            <label class="grid gap-2 text-sm font-medium">
                Título
                <input class="rounded-lg border border-slate-300 px-3 py-2.5" name="title" value="{{ old('title', $slide->title) }}" maxlength="255" required>
                @error('title') <span class="text-sm text-red-700">{{ $message }}</span> @enderror
            </label>

            <label class="grid gap-2 text-sm font-medium">
                Subtítulo
                <textarea class="rounded-lg border border-slate-300 px-3 py-2.5" name="subtitle" rows="4" maxlength="1000">{{ old('subtitle', $slide->subtitle) }}</textarea>
                @error('subtitle') <span class="text-sm text-red-700">{{ $message }}</span> @enderror
            </label>

            <div class="grid gap-5 sm:grid-cols-2">
                <label class="grid gap-2 text-sm font-medium">
                    Texto del botón
                    <input class="rounded-lg border border-slate-300 px-3 py-2.5" name="button_text" value="{{ old('button_text', $slide->button_text) }}" maxlength="100" placeholder="Explorar viajes">
                    @error('button_text') <span class="text-sm text-red-700">{{ $message }}</span> @enderror
                </label>
                <label class="grid gap-2 text-sm font-medium">
                    Enlace del botón
                    <input class="rounded-lg border border-slate-300 px-3 py-2.5" name="button_url" value="{{ old('button_url', $slide->button_url) }}" maxlength="2048" placeholder="#viajes">
                    @error('button_url') <span class="text-sm text-red-700">{{ $message }}</span> @enderror
                </label>
            </div>

            <label class="grid gap-2 text-sm font-medium">
                Orden
                <input class="rounded-lg border border-slate-300 px-3 py-2.5" type="number" name="sort_order" value="{{ old('sort_order', $slide->sort_order ?? 0) }}" min="0" max="9999" required>
                @error('sort_order') <span class="text-sm text-red-700">{{ $message }}</span> @enderror
            </label>

            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $slide->exists ? $slide->is_published : true))>
                Publicado en el inicio
            </label>

            <fieldset class="grid gap-3 rounded-lg border border-slate-200 p-4">
                <legend class="px-1 text-sm font-semibold">Contenido visible sobre la imagen</legend>
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="show_overlay_text" value="1" @checked(old('show_overlay_text', $slide->exists ? $slide->show_overlay_text : false))>
                    Mostrar título, subtítulo y botones
                </label>
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="show_featured_card" value="1" @checked(old('show_featured_card', $slide->exists ? $slide->show_featured_card : false))>
                    Mostrar cuadro destacado
                </label>
                <small class="text-slate-600">Estas opciones permiten mantener cada banner como una imagen limpia.</small>
            </fieldset>

            <button class="rounded-lg bg-emerald-900 px-4 py-3 font-semibold text-white hover:bg-emerald-800" type="submit">Guardar banner</button>
        </form>
    </div>
@endsection
