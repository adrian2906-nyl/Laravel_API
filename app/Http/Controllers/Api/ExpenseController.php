<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $expenses = Expense::where('user_id', $request->user()->id)
            ->orderByDesc('fecha')
            ->get();

        return response()->json($expenses);
    }

    public function show(Request $request, $id)
    {
        $expense = Expense::where('user_id', $request->user()->id)
            ->where('id', $id)
            ->firstOrFail();

        return response()->json($expense);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'fecha'       => ['required','date'],
            'monto'       => ['required','numeric'],
            'descripcion' => ['required','string','max:255'],
            'categoria'   => ['required','string','max:50'],
            'metodo_pago' => ['required','string','max:20'],
            'nota'        => ['nullable','string','max:255'],
        ]);

        $data['user_id'] = $request->user()->id;
        $expense = Expense::create($data);

        return response()->json(['message' => 'Gasto creado exitosamente', 'data' => $expense], 201);
    }

    public function update(Request $request, $id)
    {
        $expense = Expense::where('user_id', $request->user()->id)
            ->where('id', $id)
            ->firstOrFail();

        $data = $request->validate([
            'fecha'       => ['required','date'],
            'monto'       => ['required','numeric'],
            'descripcion' => ['required','string','max:255'],
            'categoria'   => ['required','string','max:50'],
            'metodo_pago' => ['required','string','max:20'],
            'nota'        => ['nullable','string','max:255'],
        ]);

        $expense->update($data);

        return response()->json(['message' => 'Gasto actualizado', 'data' => $expense]);
    }

    public function destroy(Request $request, $id)
    {
        $expense = Expense::where('user_id', $request->user()->id)
            ->where('id', $id)
            ->firstOrFail();

        $expense->delete();

        return response()->json(['message' => 'Gasto eliminado correctamente']);
    }
}
