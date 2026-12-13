@extends('admin.layout')

@section('title', 'Testimonios')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wider text-emerald-800">Contenido</p>
            <h1 class="mt-1 text-3xl font-semibold">Testimonios</h1>
        </div>
        <a class="rounded-lg bg-emerald-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-800" href="{{ route('admin.testimonials.create') }}">Agregar testimonio</a>
    </div>

    <div class="mt-6 grid gap-4 md:grid-cols-2">
        @forelse ($testimonials as $testimonial)
            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 class="font-semibold">{{ $testimonial->customer_name }}</h2>
                        <p class="text-sm text-slate-600">{{ $testimonial->customer_role ?: 'Viajero' }}</p>
                    </div>
                    <span class="text-amber-600" aria-label="Calificación {{ $testimonial->rating }} de 5">{{ str_repeat('★', $testimonial->rating) }}{{ str_repeat('☆', 5 - $testimonial->rating) }}</span>
                </div>
                <p class="mt-4 whitespace-pre-line text-slate-700">{{ $testimonial->comment }}</p>
                <div class="mt-5 flex items-center justify-between gap-4 border-t border-slate-100 pt-4 text-sm">
                    <span class="text-slate-600">{{ $testimonial->is_published ? 'Publicado' : 'Borrador' }}</span>
                    <div class="flex gap-3">
                        <a class="text-emerald-800 underline" href="{{ route('admin.testimonials.edit', $testimonial) }}">Editar</a>
                        <form method="POST" action="{{ route('admin.testimonials.destroy', $testimonial) }}" onsubmit="return confirm('¿Eliminar este testimonio?')">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-700 underline" type="submit">Eliminar</button>
                        </form>
                    </div>
                </div>
            </article>
        @empty
            <p class="rounded-xl border border-slate-200 bg-white p-6 text-slate-500">Aún no hay testimonios. Agrega uno cuando tengas una reseña real de un viajero.</p>
        @endforelse
    </div>
    <div class="mt-5">{{ $testimonials->links() }}</div>
@endsection
