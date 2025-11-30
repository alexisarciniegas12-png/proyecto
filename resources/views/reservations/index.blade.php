<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Reservación
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                @if(session('success'))
                    <div class="mb-4 p-2 bg-green-200 text-green-800 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Botón Nueva Reservación (Visible solo para Clientes) --}}
                @if(auth()->user()->role->name === 'Cliente')
                    <a href="{{ route('reservations.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded">Nueva Reservación</a>
                @endif

                <table class="w-full mt-4 border-collapse border border-gray-300">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border p-2">ID</th>
                            <th class="border p-2">Usuario</th>
                            <th class="border p-2">Evento</th>
                            <th class="border p-2">Fecha</th>
                            <th class="border p-2">Estado</th>
                            <th class="border p-2">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($reservations as $reservation)
                            {{-- FILTRADO: Los Clientes solo ven sus propias reservas --}}
                            @if(auth()->user()->role->name !== 'Cliente' || $reservation->user_id === auth()->user()->id)
                            
                                <tr>
                                    <td class="border p-2">{{ $reservation->id }}</td>
                                    <td class="border p-2">{{ $reservation->user->name }}</td>
                                    <td class="border p-2">{{ $reservation->event->title }}</td>
                                    <td class="border p-2">{{ $reservation->reservation_date }}</td>
                                    
                                    {{-- CAMBIO CRUCIAL: Traducción y estilos del Estado --}}
                                    <td class="border p-2">
                                        @switch($reservation->status)
                                            @case('Pending')
                                                <span class="font-semibold text-yellow-600">Pendiente</span>
                                                @break
                                            @case('Confirmed')
                                                <span class="font-semibold text-green-600">Confirmada</span>
                                                @break
                                            @case('Cancelled')
                                                <span class="font-semibold text-red-600">Cancelada</span>
                                                @break
                                            @default
                                                {{ $reservation->status }}
                                        @endswitch
                                    </td>
                                    
                                    <td class="border p-2 flex gap-2">
                                        {{-- CORRECCIÓN: Acciones solo para Admin/Empleado --}}
                                        @if(auth()->user()->role->name !== '')
                                            <a href="{{ route('reservations.edit', $reservation) }}" class="bg-yellow-500 text-white px-3 py-1 rounded">Editar</a>
                                            <form action="{{ route('reservations.destroy', $reservation) }}" method="POST" onsubmit="return confirm('¿Está seguro?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded">Eliminar</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $reservations->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>