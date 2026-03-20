<x-layout>
    <div class="min-h-screen bg-gray-100 py-10">
        <div class="container mx-auto px-4 max-w-lg">

            {{-- Back --}}
            <div class="mb-6">
                <a href="/tareas" class="text-blue-600 hover:text-blue-800 text-sm font-medium">&larr; Volver a tareas</a>
                <h1 class="text-3xl font-bold text-gray-800 mt-2">Detalle de Tarea</h1>
            </div>

            {{-- Card --}}
            <div class="bg-white rounded-2xl shadow p-8 space-y-5">

                <div>
                    <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">ID</span>
                    <p class="text-gray-800 font-medium mt-1">#{{ $tarea->id }}</p>
                </div>

                <div>
                    <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Descripción</span>
                    <p class="text-gray-800 mt-1">{{ $tarea->description }}</p>
                </div>

                <div>
                    <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Estado</span>
                    <div class="mt-1">
                        @php
                            $badgeClass = match($tarea->state) {
                                'completada'   => 'bg-green-100 text-green-700',
                                'en progreso'  => 'bg-yellow-100 text-yellow-700',
                                default        => 'bg-gray-100 text-gray-600',
                            };
                        @endphp
                        <span class="inline-block {{ $badgeClass }} text-xs font-semibold px-3 py-1 rounded-full capitalize">
                            {{ $tarea->state }}
                        </span>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="flex gap-3 pt-2">
                    <a href="/tareas/{{ $tarea->id }}/edit"
                       class="flex-1 text-center bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-2 rounded-lg transition">
                        Editar
                    </a>

                    <form action="/tareas/{{ $tarea->id }}" method="POST" class="flex-1"
                          onsubmit="return confirm('¿Eliminar esta tarea?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="w-full bg-red-500 hover:bg-red-600 text-white text-sm font-medium py-2 rounded-lg transition">
                            Eliminar
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</x-layout>