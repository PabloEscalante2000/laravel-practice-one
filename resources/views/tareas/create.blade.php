<x-layout>
    <div class="min-h-screen bg-gray-100 py-10">
        <div class="container mx-auto px-4 max-w-lg">

            {{-- Header --}}
            <div class="mb-6">
                <a href="/tareas" class="text-blue-600 hover:text-blue-800 text-sm font-medium">&larr; Volver a tareas</a>
                <h1 class="text-3xl font-bold text-gray-800 mt-2">Nueva Tarea</h1>
            </div>

            {{-- Form --}}
            <div class="bg-white rounded-2xl shadow p-8" style="padding: 32px">
                <form action="/tareas/create" method="POST" class="space-y-5">
                    @csrf

                    <div style="margin-bottom: 20px">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-1" style="margin-bottom: 4px">Descripción</label>
                        <input
                            type="text"
                            id="description"
                            name="description"
                            placeholder="Escribe la descripción de la tarea..."
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                        />
                    </div>

                    <div style="margin-bottom: 20px">
                        <label for="state" class="block text-sm font-medium text-gray-700" style="margin-bottom: 4px">Estado</label>
                        <select
                            id="state"
                            name="state"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition bg-white"
                        >
                            <option value="">Selecciona un estado</option>
                            <option value="pendiente">Pendiente</option>
                            <option value="en progreso">En progreso</option>
                            <option value="completada">Completada</option>
                        </select>
                    </div>

                    <button
                        type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 rounded-lg transition text-sm"
                    >
                        Guardar tarea
                    </button>
                </form>
            </div>

        </div>
    </div>
</x-layout>