<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Crear Reservación
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('reservations.store') }}">
                    @csrf

                    <div class="mb-4">
                        <label class="block font-medium">Evento</label>
                        <select name="event_id" class="border rounded w-full p-2">
                            @foreach($events as $event)
                                <option value="{{ $event->id }}">{{ $event->title }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium">Fecha Reservacion</label>
                        <input type="date" name="reservation_date" class="border rounded w-full p-2">
                    </div>

                    <div class="mt-6">
                        <button class="bg-blue-500 text-white px-4 py-2 rounded">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
