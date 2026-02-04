<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expense;
use App\Models\Provider;

class ExpenseController extends Controller
{
    public function index()
    {
        $expenses = Expense::with('provider')->orderBy('date', 'desc')->get();
        $providers = Provider::orderBy('name')->get();

        return view('expenses.index', compact('expenses', 'providers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'provider_id'  => 'required|exists:providers,id',
            'amount'       => 'required|numeric|min:0',
            'concept'      => 'required|string|max:255',
            'date'         => 'required|date',
            'description'  => 'nullable|string|max:500',
        ]);

        Expense::create($request->all());

        return redirect()->route('expenses.index')
            ->with('success', 'Gasto registrado correctamente');
    }

    public function update(Request $request, Expense $expense)
    {
        $request->validate([
            'provider_id'  => 'required|exists:providers,id',
            'amount'       => 'required|numeric|min:0',
            'concept'      => 'required|string|max:255',
            'date'         => 'required|date',
            'description'  => 'nullable|string|max:500',
        ]);

        $expense->update($request->all());

        return redirect()->route('expenses.index')
            ->with('success', 'Gasto actualizado correctamente');
    }

    public function destroy(Expense $expense)
    {
        $expense->delete();

        return redirect()->route('expenses.index')
            ->with('success', 'Gasto eliminado');
    }
}
