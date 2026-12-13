@extends('admin.layout')

@section('title', $package->exists ? 'Editar paquete' : 'Nuevo paquete')

@section('content')
    <div class="mx-auto max-w-3xl">
        <a class="text-sm text-emerald-800 underline" href="{{ route('admin.packages.index') }}">← Volver a paquetes</a>
        <h1 class="mt-3 text-3xl font-semibold">{{ $package->exists ? 'Editar paquete' : 'Agregar paquete' }}</h1>
        <p class="mt-2 text-sm text-slate-400">Estos datos controlan la tarjeta del viaje que verán tus clientes en la portada.</p>

        <form class="mt-6 grid gap-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm" method="POST" action="{{ $package->exists ? route('admin.packages.update', $package) : route('admin.packages.store') }}" enctype="multipart/form-data">
            @csrf
            @if ($package->exists)
                @method('PUT')
            @endif

            <label class="grid gap-2 text-sm font-medium">
                Nombre
                <input class="rounded-lg border border-slate-300 px-3 py-2.5" name="name" value="{{ old('name', $package->name) }}" required>
                @error('name') <span class="text-sm text-red-700">{{ $message }}</span> @enderror
            </label>
            <label class="grid gap-2 text-sm font-medium">
                Slug (URL)
                <input class="rounded-lg border border-slate-300 px-3 py-2.5" name="slug" value="{{ old('slug', $package->slug) }}" required>
                @error('slug') <span class="text-sm text-red-700">{{ $message }}</span> @enderror
            </label>
            <label class="grid gap-2 text-sm font-medium">
                Destino
                <select class="rounded-lg border border-slate-300 px-3 py-2.5" name="destination_id">
                    <option value="">Sin destino asociado</option>
                    @foreach ($destinations as $destination)
                        <option value="{{ $destination->id }}" @selected(old('destination_id', $package->destination_id) == $destination->id)>{{ $destination->name }}</option>
                    @endforeach
                </select>
                @error('destination_id') <span class="text-sm text-red-700">{{ $message }}</span> @enderror
            </label>
            <label class="grid gap-2 text-sm font-medium">
                Resumen
                <textarea class="rounded-lg border border-slate-300 px-3 py-2.5" name="summary" rows="2">{{ old('summary', $package->summary) }}</textarea>
                @error('summary') <span class="text-sm text-red-700">{{ $message }}</span> @enderror
            </label>
            <label class="grid gap-2 text-sm font-medium">
                Descripción
                <textarea class="rounded-lg border border-slate-300 px-3 py-2.5" name="description" rows="4">{{ old('description', $package->description) }}</textarea>
                @error('description') <span class="text-sm text-red-700">{{ $message }}</span> @enderror
            </label>
            <div class="grid gap-5 sm:grid-cols-3">
                <label class="grid gap-2 text-sm font-medium">Días
                    <input class="rounded-lg border border-slate-300 px-3 py-2.5" type="number" min="1" name="duration_days" value="{{ old('duration_days', $package->duration_days ?? 1) }}" required>
                    @error('duration_days') <span class="text-sm text-red-700">{{ $message }}</span> @enderror
                </label>
                <label class="grid gap-2 text-sm font-medium">Precio (USD)
                    <input class="rounded-lg border border-slate-300 px-3 py-2.5" type="number" step="0.01" min="0" name="price" value="{{ old('price', $package->price) }}" required>
                    @error('price') <span class="text-sm text-red-700">{{ $message }}</span> @enderror
                </label>
                <label class="grid gap-2 text-sm font-medium">Máx. viajeros
                    <input class="rounded-lg border border-slate-300 px-3 py-2.5" type="number" min="1" name="max_travelers" value="{{ old('max_travelers', $package->max_travelers) }}">
                    @error('max_travelers') <span class="text-sm text-red-700">{{ $message }}</span> @enderror
                </label>
            </div>
            <label class="grid gap-2 text-sm font-medium">
                Subir imagen desde tu equipo
                <input class="rounded-lg border border-slate-300 px-3 py-2.5" type="file" name="image_file" accept=".jpg,.jpeg,.png,.webp">
                <span class="text-xs font-normal text-slate-500">JPG, PNG o WebP; máximo 10 MB. Si subes un archivo, reemplazará la imagen actual.</span>
                @error('image_file') <span class="text-sm text-red-700">{{ $message }}</span> @enderror
            </label>
            <label class="grid gap-2 text-sm font-medium">
                O usar imagen de la tarjeta (URL)
                <input class="rounded-lg border border-slate-300 px-3 py-2.5" type="url" name="featured_image" value="{{ old('featured_image', $package->image_path ? '' : $package->featured_image) }}">
                <span class="text-xs font-normal text-slate-500">También puedes pegar la dirección web de la foto.</span>
                @error('featured_image') <span class="text-sm text-red-700">{{ $message }}</span> @enderror
            </label>
            @if ($package->resolvedFeaturedImageUrl())
                <div>
                    <p class="mb-2 text-sm font-medium">Vista previa de la imagen</p>
                    <img class="admin-package-form-preview" src="{{ $package->resolvedFeaturedImageUrl() }}" alt="Vista previa para {{ $package->name }}">
                </div>
            @endif
            <section class="grid gap-5 rounded-lg border border-slate-200 p-4" aria-labelledby="package-whatsapp-title">
                <div>
                    <h2 class="font-semibold" id="package-whatsapp-title">Reservas por WhatsApp</h2>
                    <p class="mt-1 text-sm font-normal text-slate-500">Configura el contacto del guía para este viaje. Si dejas el número vacío, se usará el WhatsApp general de Configuración.</p>
                </div>
                <label class="grid gap-2 text-sm font-medium">
                    WhatsApp del guía
                    <input class="rounded-lg border border-slate-300 px-3 py-2.5" type="tel" name="whatsapp_phone" value="{{ old('whatsapp_phone', $package->whatsapp_phone) }}" maxlength="25" placeholder="+51 999 999 999">
                    <span class="text-xs font-normal text-slate-500">Incluye el código del país; por ejemplo, +51 para Perú.</span>
                    @error('whatsapp_phone') <span class="text-sm text-red-700">{{ $message }}</span> @enderror
                </label>
                <label class="grid gap-2 text-sm font-medium">
                    Mensaje de reserva
                    <textarea class="rounded-lg border border-slate-300 px-3 py-2.5" name="whatsapp_message" rows="3" maxlength="500" placeholder="Quiero hacer una reserva de viaje: {viaje}.">{{ old('whatsapp_message', $package->whatsapp_message) }}</textarea>
                    <span class="text-xs font-normal text-slate-500">Puedes personalizarlo para este viaje. Usa {viaje} para insertar automáticamente “{{ $package->name ?: 'el nombre del viaje' }}”. Si lo dejas vacío, se creará un mensaje con el nombre del viaje.</span>
                    @error('whatsapp_message') <span class="text-sm text-red-700">{{ $message }}</span> @enderror
                </label>
            </section>
            <div class="flex flex-wrap gap-6">
                @foreach (['is_featured' => 'Destacado en el banner', 'is_published' => 'Publicado en el sitio'] as $field => $label)
                    <label class="flex items-center gap-2 text-sm">
                        <input type="checkbox" name="{{ $field }}" value="1" @checked(old($field, $package->{$field} ?? ($field === 'is_published')))> {{ $label }}
                    </label>
                @endforeach
            </div>
            <button class="rounded-lg bg-emerald-900 px-4 py-3 font-semibold text-white hover:bg-emerald-800" type="submit">Guardar paquete</button>
        </form>
    </div>
@endsection
