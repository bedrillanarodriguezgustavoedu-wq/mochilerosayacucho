@extends('admin.layout')

@section('title', $testimonial->exists ? 'Editar testimonio' : 'Nuevo testimonio')

@section('content')
    <div class="mx-auto max-w-3xl">
        <a class="text-sm text-emerald-800 underline" href="{{ route('admin.testimonials.index') }}">← Volver a testimonios</a>
        <h1 class="mt-3 text-3xl font-semibold">{{ $testimonial->exists ? 'Editar testimonio' : 'Agregar testimonio' }}</h1>

        <form class="mt-6 grid gap-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm" method="POST" action="{{ $testimonial->exists ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store') }}">
            @csrf
            @if ($testimonial->exists)
                @method('PUT')
            @endif
            <label class="grid gap-2 text-sm font-medium">Nombre del viajero
                <input class="w-full rounded-lg border border-slate-300 px-3 py-2.5" name="customer_name" value="{{ old('customer_name', $testimonial->customer_name) }}" required maxlength="255">
                @error('customer_name') <span class="text-sm text-red-700">{{ $message }}</span> @enderror
            </label>
            <label class="grid gap-2 text-sm font-medium">Cargo o lugar de origen (opcional)
                <input class="w-full rounded-lg border border-slate-300 px-3 py-2.5" name="customer_role" value="{{ old('customer_role', $testimonial->customer_role) }}" maxlength="255">
                @error('customer_role') <span class="text-sm text-red-700">{{ $message }}</span> @enderror
            </label>
            <label class="grid gap-2 text-sm font-medium">URL de foto (opcional)
                <input class="w-full rounded-lg border border-slate-300 px-3 py-2.5" type="url" name="customer_photo" value="{{ old('customer_photo', $testimonial->customer_photo) }}">
                @error('customer_photo') <span class="text-sm text-red-700">{{ $message }}</span> @enderror
            </label>
            <label class="grid gap-2 text-sm font-medium">Calificación
                <select class="w-full rounded-lg border border-slate-300 px-3 py-2.5" name="rating" required>
                    @foreach (range(5, 1) as $rating)
                        <option value="{{ $rating }}" @selected((int) old('rating', $testimonial->rating ?? 5) === $rating)>{{ $rating }} de 5 estrellas</option>
                    @endforeach
                </select>
                @error('rating') <span class="text-sm text-red-700">{{ $message }}</span> @enderror
            </label>
            <label class="grid gap-2 text-sm font-medium">Reseña
                <textarea class="w-full rounded-lg border border-slate-300 px-3 py-2.5" name="comment" rows="5" required>{{ old('comment', $testimonial->comment) }}</textarea>
                @error('comment') <span class="text-sm text-red-700">{{ $message }}</span> @enderror
            </label>
            <div class="flex flex-wrap gap-6">
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $testimonial->is_featured))> Destacado</label>
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $testimonial->is_published))> Publicado</label>
            </div>
            <button class="rounded-lg bg-emerald-900 px-4 py-3 font-semibold text-white hover:bg-emerald-800" type="submit">Guardar testimonio</button>
        </form>
    </div>
@endsection
