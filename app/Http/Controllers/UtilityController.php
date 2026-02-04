<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Provider;
use App\Models\Income;
use App\Models\Expense;

class UtilityController extends Controller
{
    public function index(Request $request)
    {
        $providerId = $request->query('provider_id');
        $from = $request->query('from');
        $to = $request->query('to');

        $incomesQuery = Income::query();
        $expensesQuery = Expense::query();

        if (!empty($providerId)) {
            $incomesQuery->where('provider_id', $providerId);
            $expensesQuery->where('provider_id', $providerId);
        }

        if (!empty($from)) {
            $incomesQuery->whereDate('date', '>=', $from);
            $expensesQuery->whereDate('date', '>=', $from);
        }

        if (!empty($to)) {
            $incomesQuery->whereDate('date', '<=', $to);
            $expensesQuery->whereDate('date', '<=', $to);
        }

        $totalIncomes = (float) $incomesQuery->sum('amount');
        $totalExpenses = (float) $expensesQuery->sum('amount');
        $utility = $totalIncomes - $totalExpenses;

        $providersList = Provider::orderBy('name')->get();

        $providers = Provider::query()
            ->when(!empty($providerId), fn($q) => $q->where('id', $providerId))
            ->with([
                'incomes' => function ($q) use ($from, $to) {
                    if (!empty($from)) $q->whereDate('date', '>=', $from);
                    if (!empty($to))   $q->whereDate('date', '<=', $to);
                    $q->orderByDesc('date');
                },
                'expenses' => function ($q) use ($from, $to) {
                    if (!empty($from)) $q->whereDate('date', '>=', $from);
                    if (!empty($to))   $q->whereDate('date', '<=', $to);
                    $q->orderByDesc('date');
                }
            ])
            ->orderBy('name')
            ->get()
            ->map(function ($p) {
                $p->total_incomes  = (float) $p->incomes->sum('amount');
                $p->total_expenses = (float) $p->expenses->sum('amount');
                $p->utility        = $p->total_incomes - $p->total_expenses;
                return $p;
            });

        return view('utilities.index', [
            'providers' => $providers,
            'providersList' => $providersList,
            'totalIncomes' => $totalIncomes,
            'totalExpenses' => $totalExpenses,
            'utility' => $utility,
            'filters' => [
                'provider_id' => $providerId,
                'from' => $from,
                'to' => $to,
            ],
        ]);
    }
}
