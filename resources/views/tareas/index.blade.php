<x-layout>
    <div class="min-h-screen bg-gray-100 py-10">
        <div class="container mx-auto px-4 max-w-4xl">

            {{-- Header --}}
            <div class="flex items-center justify-between mb-6">
                <h1 class="text-3xl font-bold text-gray-800">Lista de Tareas</h1>
                <a href="/tareas/create" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition">
                    + Nueva tarea
                </a>
            </div>

            {{-- Table --}}
            <div class="bg-white rounded-2xl shadow overflow-hidden">
                <table class="w-full text-sm text-left">
                    <thead class="bg-blue-600 text-white uppercase text-xs tracking-wider">
                        <tr>
                            <th class="px-6 py-4">ID</th>
                            <th class="px-6 py-4">Descripción</th>
                            <th class="px-6 py-4">Estado</th>
                            <th class="px-6 py-4 text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-gray-700">
                        @forelse ($tareas as $tarea)
                            {{-- Example row (remove when using real data) --}}
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 font-medium text-gray-500">{{$tarea->id}}</td>
                                <td class="px-6 py-4">{{$tarea->description}}</td>
                                <td class="px-6 py-4">
                                    @if ($tarea->state === "completada")
                                        <span class="inline-block bg-green-100 text-green-700 text-xs font-semibold px-3 py-1 rounded-full">
                                            {{$tarea->state}}
                                        </span>
                                    @elseif ($tarea->state === "en progreso")
                                        <span class="inline-block bg-yellow-100 text-yellow-700 text-xs font-semibold px-3 py-1 rounded-full">
                                            {{$tarea->state}}
                                        </span>
                                    @else 
                                        <span class="inline-block bg-gray-100 text-gray-700 text-xs font-semibold px-3 py-1 rounded-full">
                                            {{$tarea->state}}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center space-x-2">
                                    <a href="/tareas/{{$tarea->id}}" class="text-green-500 hover:text-green-700 font-medium">Ver info</a>
                                </td>
                            </tr>
                        @empty
                            {{-- Empty state --}}
                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center text-gray-400">
                                    No hay tareas registradas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-layout>