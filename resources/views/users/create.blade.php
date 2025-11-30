<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Crear Usuario
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('users.store') }}">
                    @csrf

                    <div>
                        <label class="block">Nombre</label>
                        <input type="text" name="name" class="border rounded w-full p-2">
                    </div>

                    <div class="mt-4">
                        <label class="block">Correo</label>
                        <input type="email" name="email" class="border rounded w-full p-2">
                    </div>

                    <div class="mt-4">
                        <label class="block">Contraseña</label>
                        <input type="password" name="password" class="border rounded w-full p-2">
                    </div>

                    <div class="mt-4">
                        <label class="block">Rol</label>
                        <select name="role_id" class="border rounded w-full p-2">
                            @foreach($roles as $role)
                                <option value="{{ $role->id }}">{{ $role->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mt-6">
                        <button class="bg-blue-500 text-white px-4 py-2 rounded">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
