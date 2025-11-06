@php($editing = isset($expense))

<div class="space-y-6 text-center">

    {{-- FILA 1: Fecha y Monto --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 justify-center">
        <div class="mx-auto w-72">
            <label for="fecha" class="block text-sm font-medium text-gray-700 mb-1 text-left">Fecha</label>
            <input id="fecha" name="fecha" type="date"
                   value="{{ old('fecha', $editing ? optional($expense->fecha)->format('Y-m-d') : '') }}"
                   class="w-full rounded-md border border-gray-300 bg-gray-50 px-3 py-2 text-gray-700 focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400 transition">
        </div>

        <div class="mx-auto w-72">
            <label for="monto" class="block text-sm font-medium text-gray-700 mb-1 text-left">Monto</label>
            <input id="monto" name="monto" type="number" step="0.01"
                   placeholder="$0.00"
                   value="{{ old('monto', $editing ? $expense->monto : '') }}"
                   class="w-full rounded-md border border-gray-300 bg-gray-50 px-3 py-2 text-gray-700 focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400 transition">
        </div>
    </div>

    {{-- Descripción --}}
    <div class="mx-auto w-3/4 md:w-3/5">
        <label for="descripcion" class="block text-sm font-medium text-gray-700 mb-1 text-left">Descripción</label>
        <input id="descripcion" name="descripcion" type="text"
               placeholder="Ej. Compra supermercado, gasolina..."
               value="{{ old('descripcion', $editing ? $expense->descripcion : '') }}"
               class="w-full rounded-md border border-gray-300 bg-gray-50 px-3 py-2 text-gray-700 focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400 transition">
    </div>

    {{-- Categoría y Método --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 justify-center">
        <div class="mx-auto w-72">
            <label for="categoria" class="block text-sm font-medium text-gray-700 mb-1 text-left">Categoría</label>
            <select id="categoria" name="categoria"
                    class="w-full rounded-md border border-gray-300 bg-gray-50 px-3 py-2 text-gray-700 focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400 transition">
                @foreach(['General','Alimentación','Transporte','Salud','Entretenimiento','Hogar','Educación','Otros'] as $opt)
                    <option value="{{ $opt }}" @selected(old('categoria', $editing ? $expense->categoria : 'General') === $opt)>
                        {{ $opt }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mx-auto w-72">
            <label for="metodo_pago" class="block text-sm font-medium text-gray-700 mb-1 text-left">Método de pago</label>
            <select id="metodo_pago" name="metodo_pago"
                    class="w-full rounded-md border border-gray-300 bg-gray-50 px-3 py-2 text-gray-700 focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400 transition">
                @foreach(['Efectivo','Tarjeta','Transferencia','Crédito','Otro'] as $opt)
                    <option value="{{ $opt }}" @selected(old('metodo_pago', $editing ? $expense->metodo_pago : 'Efectivo') === $opt)>
                        {{ $opt }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    {{-- Nota --}}
    <div class="mx-auto w-3/4 md:w-3/5">
        <label for="nota" class="block text-sm font-medium text-gray-700 mb-1 text-left">Nota (opcional)</label>
        <textarea id="nota" name="nota" rows="3"
                  placeholder="Comentario breve..."
                  class="w-full rounded-md border border-gray-300 bg-gray-50 px-3 py-2 text-gray-700 focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400 transition">{{ old('nota', $editing ? $expense->nota : '') }}</textarea>
    </div>

    {{-- BOTONES --}}
    <div class="pt-6 border-t border-gray-200 mt-6 flex justify-center">
        <a href="{{ route('expenses.index') }}"
        class="px-6 py-2.5 rounded-md bg-white text-gray-700 font-semibold border border-gray-400 shadow-sm hover:shadow-md hover:bg-gray-50 transition">
            Cancelar
        </a>
        <button type="submit"
                class="ml-4 px-6 py-2.5 rounded-md bg-white text-gray-700 font-semibold border border-gray-400 shadow-sm hover:shadow-md hover:bg-gray-50 transition">
            {{ $editing ? 'Actualizar Gasto' : 'Guardar Gasto' }}
        </button>
    </div>


</div>
