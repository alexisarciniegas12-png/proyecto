<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Eventos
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

                @if(auth()->user()->role->name === 'Administrador' || auth()->user()->role->name === 'Empleado')
                    <a href="{{ route('events.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded">Nuevo Evento</a>
                @endif

                <table class="w-full mt-4 border-collapse border border-gray-300">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border p-2">ID</th>
                            <th class="border p-2">Titulo</th>
                            <th class="border p-2">Fecha</th>
                            <th class="border p-2">Local</th>
                            <th class="border p-2">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($events as $event)
                            <tr>
                                <td class="border p-2">{{ $event->id }}</td>
                                <td class="border p-2">{{ $event->title }}</td>
                                <td class="border p-2">{{ $event->date }}</td>
                                <td class="border p-2">{{ $event->location }}</td>
                                <td class="border p-2 flex gap-2">
                                    @if(auth()->user()->role->name === 'Administrador' || auth()->user()->role->name === 'Empleado')
                                        <a href="{{ route('events.edit', $event) }}"
                                            class="bg-yellow-500 text-white px-3 py-1 rounded">Editar</a>

                                        <form action="{{ route('events.destroy', $event) }}" method="POST"
                                            onsubmit="return confirm('Esta seguro?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="bg-red-600 text-white px-3 py-1 rounded">Eliminar</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $events->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
