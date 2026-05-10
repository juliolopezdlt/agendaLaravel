<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detalle del Contacto
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 space-y-3">

                <p><span class="font-semibold">Nombre:</span> {{ $contacto->nombre }}</p>
                <p><span class="font-semibold">Apellidos:</span> {{ $contacto->apellidos }}</p>
                <p><span class="font-semibold">Dirección:</span> {{ $contacto->direccion ?? '—' }}</p>
                <p><span class="font-semibold">Correo:</span> {{ $contacto->correo }}</p>
                <p><span class="font-semibold">Teléfono:</span> {{ $contacto->telefono }}</p>

                <div class="flex gap-4 pt-4">
                    <a href="{{ route('contactos.edit', $contacto->id) }}"
                       class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">
                        Editar
                    </a>
                    <a href="{{ route('contactos.index') }}"
                       class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                        Volver al listado
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
