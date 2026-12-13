@extends('admin.layout')

@section('title', 'Experiencias')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wider text-emerald-800">Contenido</p>
            <h1 class="mt-1 text-3xl font-semibold">Experiencias</h1>
        </div>
        <a class="rounded-lg bg-emerald-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-800" href="{{ route('admin.experiences.create') }}">Agregar experiencia</a>
    </div>

    <div class="mt-6 overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="w-full min-w-[720px] text-left text-sm">
            <thead class="border-b border-slate-200 bg-slate-50 text-slate-600">
                <tr>
                    <th class="px-4 py-3 font-medium">Experiencia</th>
                    <th class="px-4 py-3 font-medium">Destino</th>
                    <th class="px-4 py-3 font-medium">Precio</th>
                    <th class="px-4 py-3 font-medium">Estado</th>
                    <th class="px-4 py-3 text-right font-medium">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($experiences as $experience)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $experience->name }}</td>
                        <td class="px-4 py-3">{{ $experience->destination?->name ?? 'Sin destino' }}</td>
                        <td class="px-4 py-3">{{ $experience->price !== null ? '$'.number_format((float) $experience->price, 2).' USD' : 'Consultar' }}</td>
                        <td class="px-4 py-3">{{ $experience->is_published ? 'Publicado' : 'Borrador' }}</td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-3">
                                <a class="text-emerald-800 underline" href="{{ route('admin.experiences.edit', $experience) }}">Editar</a>
                                <form method="POST" action="{{ route('admin.experiences.destroy', $experience) }}" onsubmit="return confirm('¿Eliminar esta experiencia?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-700 underline" type="submit">Eliminar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td class="px-4 py-6 text-slate-500" colspan="5">Todavía no hay experiencias.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-5">{{ $experiences->links() }}</div>
@endsection
