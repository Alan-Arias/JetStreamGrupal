<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-8 rounded-lg shadow">
                <div class="flex justify-between mb-6">
                    <h2 class="text-2xl font-bold">Personas</h2>
                    <a href="{{ route('personas.create') }}" class="bg-indigo-600 text-white px-6 py-2 rounded">Crear</a>
                </div>

                @if(session('message'))
                    <div class="bg-green-100 text-green-700 p-4 rounded mb-6">{{ session('message') }}</div>
                @endif

                <table class="w-full border">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-3 text-left">Nombre</th>
                            <th class="p-3 text-left">Apellido</th>
                            <th class="p-3 text-left">Email</th>
                            <th class="p-3 text-left">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($personas as $p)
                        <tr class="border-b">
                            <td class="p-3">{{ $p->nombre }}</td>
                            <td class="p-3">{{ $p->apellido }}</td>
                            <td class="p-3">{{ $p->email }}</td>
                            <td class="p-3">
                                <a href="{{ route('personas.edit', $p->id) }}" class="text-blue-600 mr-3">Editar</a>
                                <form action="{{ route('personas.destroy', $p->id) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" onclick="return confirm('¿Seguro?')" class="text-red-600">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>