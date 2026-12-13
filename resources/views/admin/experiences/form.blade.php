@extends('admin.layout')

@section('title', $experience->exists ? 'Editar experiencia' : 'Nueva experiencia')

@section('content')
    <div class="mx-auto max-w-3xl">
        <a class="text-sm text-emerald-800 underline" href="{{ route('admin.experiences.index') }}">← Volver a experiencias</a>
        <h1 class="mt-3 text-3xl font-semibold">{{ $experience->exists ? 'Editar experiencia' : 'Agregar experiencia' }}</h1>

        <form class="mt-6 grid gap-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm" method="POST" action="{{ $experience->exists ? route('admin.experiences.update', $experience) : route('admin.experiences.store') }}">
            @csrf
            @if ($experience->exists)
                @method('PUT')
            @endif
            <label class="grid gap-2 text-sm font-medium">Nombre
                <input class="w-full rounded-lg border border-slate-300 px-3 py-2.5" name="name" value="{{ old('name', $experience->name) }}" required maxlength="255">
                @error('name') <span class="text-sm text-red-700">{{ $message }}</span> @enderror
            </label>
            <label class="grid gap-2 text-sm font-medium">Slug (URL)
                <input class="w-full rounded-lg border border-slate-300 px-3 py-2.5" name="slug" value="{{ old('slug', $experience->slug) }}" required maxlength="255">
                @error('slug') <span class="text-sm text-red-700">{{ $message }}</span> @enderror
            </label>
            <label class="grid gap-2 text-sm font-medium">Destino
                <select class="w-full rounded-lg border border-slate-300 px-3 py-2.5" name="destination_id">
                    <option value="">Sin destino asociado</option>
                    @foreach ($destinations as $destination)
                        <option value="{{ $destination->id }}" @selected(old('destination_id', $experience->destination_id) == $destination->id)>{{ $destination->name }}</option>
                    @endforeach
                </select>
                @error('destination_id') <span class="text-sm text-red-700">{{ $message }}</span> @enderror
            </label>
            <label class="grid gap-2 text-sm font-medium">Descripción
                <textarea class="w-full rounded-lg border border-slate-300 px-3 py-2.5" name="description" rows="5">{{ old('description', $experience->description) }}</textarea>
                @error('description') <span class="text-sm text-red-700">{{ $message }}</span> @enderror
            </label>
            <div class="grid gap-5 sm:grid-cols-2">
                <label class="grid gap-2 text-sm font-medium">Duración (minutos)
                    <input class="w-full rounded-lg border border-slate-300 px-3 py-2.5" type="number" min="1" name="duration_minutes" value="{{ old('duration_minutes', $experience->duration_minutes) }}">
                    @error('duration_minutes') <span class="text-sm text-red-700">{{ $message }}</span> @enderror
                </label>
                <label class="grid gap-2 text-sm font-medium">Precio (opcional)
                    <input class="w-full rounded-lg border border-slate-300 px-3 py-2.5" type="number" min="0" step="0.01" name="price" value="{{ old('price', $experience->price) }}">
                    @error('price') <span class="text-sm text-red-700">{{ $message }}</span> @enderror
                </label>
            </div>
            <label class="grid gap-2 text-sm font-medium">URL de imagen
                <input class="w-full rounded-lg border border-slate-300 px-3 py-2.5" type="url" name="featured_image" value="{{ old('featured_image', $experience->featured_image) }}">
                @error('featured_image') <span class="text-sm text-red-700">{{ $message }}</span> @enderror
            </label>
            <div class="flex flex-wrap gap-6">
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $experience->is_featured))> Destacada</label>
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $experience->is_published ?? true))> Publicada</label>
            </div>
            <button class="rounded-lg bg-emerald-900 px-4 py-3 font-semibold text-white hover:bg-emerald-800" type="submit">Guardar experiencia</button>
        </form>
    </div>
@endsection
