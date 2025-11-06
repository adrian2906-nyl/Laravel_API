<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use Illuminate\Http\Request;

class ExpenseWebController extends Controller
{
    public function index(Request $request)
    {
        $expenses = Expense::where('user_id', $request->user()->id)
            ->latest('fecha')
            ->paginate(10);

        $total = Expense::where('user_id', $request->user()->id)->sum('monto');

        return view('expenses.index', compact('expenses', 'total'));
    }

    public function create()
    {
        // opciones de selects (también las uso en edit)
        $categorias = ['General','Alimentación','Transporte','Salud','Entretenimiento','Hogar','Educación','Otros'];
        $metodos = ['Efectivo','Tarjeta','Transferencia','Crédito','Otro'];

        return view('expenses.create', compact('categorias','metodos'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'fecha'       => ['required','date'],
            'monto'       => ['required','numeric','between:-99999999999.99,99999999999.99'],
            'descripcion' => ['required','string','max:255'],
            'categoria'   => ['required','string','max:50'],
            'metodo_pago' => ['required','string','max:20'],
            'nota'        => ['nullable','string','max:255'],
        ]);

        // gracias a la relación ya no tendrás el error 😉
        $request->user()->expenses()->create($data);

        return redirect()->route('expenses.index')->with('status', 'Gasto creado.');
    }

    public function edit(Request $request, Expense $expense)
    {
        abort_if($expense->user_id !== $request->user()->id, 403);

        $categorias = ['General','Alimentación','Transporte','Salud','Entretenimiento','Hogar','Educación','Otros'];
        $metodos = ['Efectivo','Tarjeta','Transferencia','Crédito','Otro'];

        return view('expenses.edit', compact('expense','categorias','metodos'));
    }

    public function update(Request $request, Expense $expense)
    {
        abort_if($expense->user_id !== $request->user()->id, 403);

        $data = $request->validate([
            'fecha'       => ['required','date'],
            'monto'       => ['required','numeric','between:-99999999999.99,99999999999.99'],
            'descripcion' => ['required','string','max:255'],
            'categoria'   => ['required','string','max:50'],
            'metodo_pago' => ['required','string','max:20'],
            'nota'        => ['nullable','string','max:255'],
        ]);

        $expense->update($data);

        return redirect()->route('expenses.index')->with('status', 'Gasto actualizado.');
    }

    public function destroy(Request $request, Expense $expense)
    {
        abort_if($expense->user_id !== $request->user()->id, 403);

        $expense->delete();

        return redirect()->route('expenses.index')->with('status', 'Gasto eliminado.');
    }


}
