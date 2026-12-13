@extends('admin.layout')

@section('title', 'Reservas')

@section('content')
    <p class="text-sm font-semibold uppercase tracking-wider text-emerald-800">Solicitudes</p>
    <h1 class="mt-1 text-3xl font-semibold">Reservas</h1>

    <div class="mt-6 overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="w-full min-w-[900px] text-left text-sm">
            <thead class="border-b border-slate-200 bg-slate-50 text-slate-600">
                <tr>
                    <th class="px-4 py-3 font-medium">Cliente</th>
                    <th class="px-4 py-3 font-medium">Viaje</th>
                    <th class="px-4 py-3 font-medium">Fecha</th>
                    <th class="px-4 py-3 font-medium">Personas</th>
                    <th class="px-4 py-3 font-medium">Total</th>
                    <th class="px-4 py-3 font-medium">Estado</th>
                    <th class="px-4 py-3 font-medium">Actualizar</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($reservations as $reservation)
                    <tr>
                        <td class="px-4 py-3">
                            <strong class="block">{{ $reservation->customer_name }}</strong>
                            <a class="text-emerald-800 underline" href="mailto:{{ $reservation->customer_email }}">{{ $reservation->customer_email }}</a>
                            <span class="block text-slate-500">{{ $reservation->customer_phone }}</span>
                        </td>
                        <td class="px-4 py-3">{{ $reservation->package?->name ?? 'Paquete eliminado' }}</td>
                        <td class="px-4 py-3">{{ $reservation->travel_date->format('d/m/Y') }}</td>
                        <td class="px-4 py-3">{{ $reservation->travelers }}</td>
                        <td class="px-4 py-3">${{ number_format((float) $reservation->total_amount, 2) }} USD</td>
                        <td class="px-4 py-3">{{ ucfirst($reservation->status) }}</td>
                        <td class="px-4 py-3">
                            <form class="flex gap-2" method="POST" action="{{ route('admin.reservations.update', $reservation) }}">
                                @csrf
                                @method('PATCH')
                                <select class="rounded border border-slate-300 px-2 py-1" name="status" aria-label="Estado de reserva">
                                    @foreach (['pending' => 'Pendiente', 'confirmed' => 'Confirmada', 'cancelled' => 'Cancelada', 'completed' => 'Completada'] as $value => $label)
                                        <option value="{{ $value }}" @selected($reservation->status === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <button class="rounded bg-emerald-900 px-3 py-1 text-white" type="submit">Guardar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td class="px-4 py-6 text-slate-500" colspan="7">Todavía no hay reservas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-5">{{ $reservations->links() }}</div>
@endsection
