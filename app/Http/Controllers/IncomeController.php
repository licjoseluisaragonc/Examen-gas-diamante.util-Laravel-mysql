<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Income;
use App\Models\Provider; // ← FALTABA

class IncomeController extends Controller
{
    public function index()
    {
        $incomes = Income::with('provider')->orderBy('date','desc')->get();
        $providers = Provider::orderBy('name')->get();

        return view('incomes.index', compact('incomes','providers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'provider_id' => 'required|exists:providers,id',
            'amount' => 'required|numeric|min:0',
            'concept' => 'required|string|max:255',
            'date' => 'required|date',
            'description' => 'nullable|string|max:500',
        ]);

        Income::create($request->all());

        return redirect()->route('incomes.index')
            ->with('success', 'Ingreso registrado correctamente');
    }

    public function update(Request $request, Income $income)
    {
        $request->validate([
            'provider_id' => 'required|exists:providers,id',
            'amount' => 'required|numeric|min:0',
            'concept' => 'required|string|max:255',
            'date' => 'required|date',
            'description' => 'nullable|string|max:500',
        ]);

        $income->update($request->all());

        return redirect()->route('incomes.index')
            ->with('success', 'Ingreso actualizado correctamente');
    }

    public function destroy(Income $income)
    {
        $income->delete();

        return redirect()->route('incomes.index')
            ->with('success', 'Ingreso eliminado');
    }
}
