<x-layout>
    <div class="min-h-screen bg-gray-100 py-10">
        <div class="container mx-auto px-4 max-w-lg">

            {{-- Header --}}
            <div class="mb-6">
                <a href="/tareas/{{ $tarea->id }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">&larr; Volver a la tarea</a>
                <h1 class="text-3xl font-bold text-gray-800 mt-2">Editar Tarea <span class="text-gray-400">#{{ $tarea->id }}</span></h1>
            </div>

            {{-- Form --}}
            <div class="bg-white rounded-2xl shadow p-8">
                <form action="/tareas/{{ $tarea->id }}" method="POST" class="space-y-5">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Descripción</label>
                        <input
                            type="text"
                            id="description"
                            name="description"
                            value="{{ $tarea->description }}"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                        />
                    </div>

                    <div>
                        <label for="state" class="block text-sm font-medium text-gray-700 mb-1">Estado</label>
                        <select
                            id="state"
                            name="state"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition bg-white"
                        >
                            <option value="pendiente"    @selected($tarea->state === 'pendiente')>Pendiente</option>
                            <option value="en progreso"  @selected($tarea->state === 'en progreso')>En progreso</option>
                            <option value="completada"   @selected($tarea->state === 'completada')>Completada</option>
                        </select>
                    </div>

                    <div class="flex gap-3 pt-2">
                        <a href="/tareas/{{ $tarea->id }}"
                           class="flex-1 text-center border border-gray-300 text-gray-600 hover:bg-gray-50 text-sm font-medium py-2 rounded-lg transition">
                            Cancelar
                        </a>
                        <button type="submit"
                                class="flex-1 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-2 rounded-lg transition">
                            Guardar cambios
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</x-layout>