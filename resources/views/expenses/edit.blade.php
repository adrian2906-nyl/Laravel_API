<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800">
                Editar Gasto #{{ $expense->id }}
            </h2>
            <a href="{{ route('expenses.index') }}"
               class="text-indigo-600 hover:text-indigo-800 font-medium underline">
                ← Volver
            </a>
        </div>
    </x-slot>

    <div class="bg-gray-50 min-h-screen flex items-start justify-center pt-10 pb-16">
        <div class="bg-white shadow-lg rounded-xl w-full max-w-2xl border border-gray-200 p-8">
            <h1 class="text-center text-2xl font-semibold text-gray-800 mb-2">Editar Gasto</h1>
            <p class="text-center text-sm text-gray-500 mb-6">Modifica los datos necesarios</p>

            <form method="POST" action="{{ route('expenses.update', $expense) }}">
                @method('PUT')
                @csrf
                @include('expenses._form', ['expense' => $expense])
            </form>
        </div>
    </div>
</x-app-layout>
