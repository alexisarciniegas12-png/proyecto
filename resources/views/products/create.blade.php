<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Crear Pedido
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('products.store') }}">
                    @csrf

                    <div class="mb-4">
                        <label class="block">Nombre</label>
                        <input type="text" name="name" class="border rounded w-full p-2">
                    </div>

                    <div class="mb-4">
                        <label class="block">Descripción</label>
                        <textarea name="description" class="border rounded w-full p-2"></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block">Precio</label>
                        <input type="number" name="price" step="0.01" class="border rounded w-full p-2">
                    </div>

                    <div class="mt-6">
                        <button class="bg-blue-500 text-white px-4 py-2 rounded">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
