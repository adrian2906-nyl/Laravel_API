<x-app-layout>
    {{-- HEADER: solo título --}}
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight tracking-wide">
            {{ __('Gastos registrados') }}
        </h2>
    </x-slot>

    <div class="py-10 bg-gradient-to-b from-slate-50 to-slate-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Flash --}}
            @if (session('status'))
                <div class="mb-6 p-4 rounded-md bg-green-100 text-green-800 border border-green-200 shadow-sm">
                    {{ session('status') }}
                </div>
            @endif

            {{-- Total + Agregar (estilo link con borde) --}}
            <div class="mt-8 mb-6 flex items-center justify-between relative z-10">
                <div class="text-slate-800 text-lg font-semibold">
                    Total del periodo: <span class="font-bold text-slate-900">${{ number_format($total, 2) }}</span>
                </div>

                {{-- Botón tipo link (como Editar), MUY visible --}}
                <a href="{{ route('expenses.create') }}"
                   class="inline-flex items-center px-4 py-2 border border-indigo-400 text-indigo-700
                          hover:bg-indigo-50 rounded-md font-semibold text-sm transition">
                    + Agregar gasto
                </a>
            </div>

            {{-- Tabla --}}
            <div class="bg-white/95 backdrop-blur-sm shadow-md ring-1 ring-slate-200 rounded-xl overflow-hidden">
                <div class="p-6 text-slate-800">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-100">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase">ID</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Fecha</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Monto</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Descripción</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Categoría</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Método</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Nota</th>
                                    <th class="px-6 py-3 text-right text-xs font-semibold text-slate-600 uppercase">Acciones</th>
                                </tr>
                            </thead>

                            <tbody class="bg-white divide-y divide-slate-200 text-sm">
                                @forelse ($expenses as $e)
                                    <tr class="hover:bg-slate-50 transition">
                                        <td class="px-6 py-4 text-slate-700 font-semibold">#{{ $e->id }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $e->fecha->format('Y-m-d') }}</td>
                                        <td class="px-6 py-4 font-medium text-slate-900">${{ number_format($e->monto, 2) }}</td>
                                        <td class="px-6 py-4">{{ $e->descripcion }}</td>

                                        <td class="px-6 py-4">
                                            <span class="inline-flex items-center px-3 py-1.5 text-[11px] font-medium rounded-full
                                                        bg-indigo-100 text-indigo-800 ring-1 ring-indigo-200 leading-5">
                                                {{ $e->categoria }}
                                            </span>
                                        </td>

                                        <td class="px-6 py-4">
                                            <span class="inline-flex items-center px-3 py-1.5 text-[11px] font-medium rounded-full
                                                        bg-sky-100 text-sky-800 ring-1 ring-sky-200 leading-5">
                                                {{ $e->metodo_pago }}
                                            </span>
                                        </td>

                                        <td class="px-6 py-4 text-slate-600">{{ $e->nota ?? '—' }}</td>

                                        <td class="px-6 py-4 text-right whitespace-nowrap">
                                            {{-- LINKS sencillos y visibles, como te gustaban --}}
                                            <a href="{{ route('expenses.edit', $e) }}"
                                               class="text-indigo-600 hover:text-indigo-800 font-medium mr-4">
                                                Editar
                                            </a>

                                            <form action="{{ route('expenses.destroy', $e) }}"
                                                  method="POST" class="inline"
                                                  onsubmit="return confirm('¿Eliminar este gasto?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="text-rose-600 hover:text-rose-800 font-medium">
                                                    Eliminar
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="px-6 py-8 text-center text-slate-500">
                                            Aún no hay gastos registrados.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">
                        {{ $expenses->links() }}
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
