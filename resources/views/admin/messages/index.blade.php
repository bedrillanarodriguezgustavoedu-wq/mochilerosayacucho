@extends('admin.layout')

@section('title', 'Mensajes')

@section('content')
    <p class="text-sm font-semibold uppercase tracking-wider text-emerald-800">Solicitudes</p>
    <h1 class="mt-1 text-3xl font-semibold">Mensajes de contacto</h1>

    <div class="mt-6 grid gap-4">
        @forelse ($messages as $contactMessage)
            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-semibold">{{ $contactMessage->subject ?: 'Consulta general' }}</h2>
                        <p class="mt-1 text-sm text-slate-600">
                            {{ $contactMessage->name }} ·
                            <a class="text-emerald-800 underline" href="mailto:{{ $contactMessage->email }}">{{ $contactMessage->email }}</a>
                            @if ($contactMessage->phone) · {{ $contactMessage->phone }} @endif
                        </p>
                    </div>
                    <form class="flex gap-2" method="POST" action="{{ route('admin.messages.update', $contactMessage) }}">
                        @csrf
                        @method('PATCH')
                        <select class="rounded border border-slate-300 px-2 py-1" name="status" aria-label="Estado del mensaje">
                            @foreach (['new' => 'Nuevo', 'read' => 'Leído', 'replied' => 'Respondido'] as $value => $label)
                                <option value="{{ $value }}" @selected($contactMessage->status === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <button class="rounded bg-emerald-900 px-3 py-1 text-white" type="submit">Guardar</button>
                    </form>
                </div>
                <p class="mt-4 whitespace-pre-line text-slate-700">{{ $contactMessage->message }}</p>
                <p class="mt-3 text-xs text-slate-500">{{ $contactMessage->created_at->format('d/m/Y H:i') }}</p>
            </article>
        @empty
            <p class="rounded-xl border border-slate-200 bg-white p-6 text-slate-500">Todavía no hay mensajes.</p>
        @endforelse
    </div>
    <div class="mt-5">{{ $messages->links() }}</div>
@endsection
