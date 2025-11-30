<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Editar Reservación
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('reservations.update', $reservation) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block font-medium">Evento</label>
                        <select name="event_id" class="border rounded w-full p-2">
                            @foreach ($events as $event)
                                <option value="{{ $event->id }}" {{ $reservation->event_id == $event->id ? 'selected' : '' }}>
                                    {{ $event->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium">Fecha Reservación</label>
                        <input type="date" name="reservation_date" value="{{ $reservation->reservation_date }}" class="border rounded w-full p-2">
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium">Estado</label>
                        <select name="status" class="border rounded w-full p-2">
                            <option value="Pending" {{ $reservation->status == 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
                            <option value="Confirmed" {{ $reservation->status == 'Confirmado' ? 'selected' : '' }}>Confirmado</option>
                            <option value="Cancelled" {{ $reservation->status == 'Cancelado' ? 'selected' : '' }}>Cancelado</option>
                        </select>
                    </div>

                    <div class="flex justify-end">
                        <a href="{{ route('reservations.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded mr-5">Cancelar</a>
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Actualizar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
