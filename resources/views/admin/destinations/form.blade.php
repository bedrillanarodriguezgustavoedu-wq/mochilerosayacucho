@extends('admin.layout')

@section('title', $destination->exists ? 'Editar destino' : 'Nuevo destino')

@section('content')
    <div class="mx-auto max-w-3xl">
        <a class="text-sm text-emerald-800 underline" href="{{ route('admin.destinations.index') }}">← Volver a destinos</a>
        <h1 class="mt-3 text-3xl font-semibold">{{ $destination->exists ? 'Editar destino' : 'Agregar destino' }}</h1>

        <form class="mt-6 grid gap-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm" method="POST" action="{{ $destination->exists ? route('admin.destinations.update', $destination) : route('admin.destinations.store') }}">
            @csrf
            @if ($destination->exists)
                @method('PUT')
            @endif

            @foreach ([
                ['name', 'Nombre'],
                ['slug', 'Slug (URL)'],
                ['country', 'País'],
                ['short_description', 'Descripción breve'],
                ['featured_image', 'URL de imagen'],
                ['starting_price', 'Precio desde'],
            ] as [$field, $label])
                <label class="grid gap-2 text-sm font-medium">
                    {{ $label }}
                    <input class="rounded-lg border border-slate-300 px-3 py-2.5" name="{{ $field }}" value="{{ old($field, $destination->{$field}) }}" @required(in_array($field, ['name', 'slug', 'country'], true))>
                    @error($field)
                        <span class="text-sm text-red-700">{{ $message }}</span>
                    @enderror
                </label>
            @endforeach

            <label class="grid gap-2 text-sm font-medium">
                Región o departamento
                <input class="rounded-lg border border-slate-300 px-3 py-2.5" name="region" list="peru-regions" value="{{ old('region', $destination->region) }}" placeholder="Selecciona o escribe una región">
                <datalist id="peru-regions">
                    @foreach ($regions as $region)
                        <option value="{{ $region }}">
                    @endforeach
                </datalist>
                <span class="text-xs font-normal text-slate-500">Elige una región del Perú o escribe otra ubicación.</span>
                @error('region')
                    <span class="text-sm text-red-700">{{ $message }}</span>
                @enderror
            </label>

            <label class="grid gap-2 text-sm font-medium">
                Descripción
                <textarea class="rounded-lg border border-slate-300 px-3 py-2.5" name="description" rows="5">{{ old('description', $destination->description) }}</textarea>
                @error('description')
                    <span class="text-sm text-red-700">{{ $message }}</span>
                @enderror
            </label>

            <div class="flex flex-wrap gap-6">
                @foreach (['is_featured' => 'Destacado', 'is_published' => 'Publicado'] as $field => $label)
                    <label class="flex items-center gap-2 text-sm">
                        <input type="checkbox" name="{{ $field }}" value="1" @checked(old($field, $destination->{$field} ?? ($field === 'is_published')))> {{ $label }}
                    </label>
                @endforeach
            </div>

            <button class="rounded-lg bg-emerald-900 px-4 py-3 font-semibold text-white hover:bg-emerald-800" type="submit">Guardar destino</button>
        </form>
    </div>
@endsection
