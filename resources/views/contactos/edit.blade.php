<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Editar Contacto
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                {{-- Mensajes de error de validación --}}
                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST"
                      action="{{ route('contactos.update', $contacto->id) }}"
                      class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="nombre" class="block font-semibold">Nombre:</label>
                        <input type="text" name="nombre" id="nombre"
                               class="border p-2 w-full rounded"
                               value="{{ old('nombre', $contacto->nombre) }}">
                    </div>

                    <div>
                        <label for="apellidos" class="block font-semibold">Apellidos:</label>
                        <input type="text" name="apellidos" id="apellidos"
                               class="border p-2 w-full rounded"
                               value="{{ old('apellidos', $contacto->apellidos) }}">
                    </div>

                    <div>
                        <label for="direccion" class="block font-semibold">Dirección:</label>
                        <input type="text" name="direccion" id="direccion"
                               class="border p-2 w-full rounded"
                               value="{{ old('direccion', $contacto->direccion) }}">
                    </div>

                    <div>
                        <label for="correo" class="block font-semibold">Correo:</label>
                        <input type="email" name="correo" id="correo"
                               class="border p-2 w-full rounded"
                               value="{{ old('correo', $contacto->correo) }}">
                    </div>

                    <div>
                        <label for="telefono" class="block font-semibold">Teléfono:</label>
                        <input type="text" name="telefono" id="telefono"
                               class="border p-2 w-full rounded"
                               value="{{ old('telefono', $contacto->telefono) }}">
                    </div>

                    <div class="flex gap-4">
                        <button type="submit"
                                class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                            Guardar cambios
                        </button>
                        <a href="{{ route('contactos.index') }}"
                           class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                            Cancelar
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
