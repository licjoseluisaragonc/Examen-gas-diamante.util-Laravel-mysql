@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6">

    <h1 class="text-2xl font-bold mb-6">Expenses</h1>

    @if($expenses->isEmpty())
        <div class="bg-white border rounded p-6 text-gray-500">
            No expenses registered
        </div>
    @else
        <div class="bg-white border rounded overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="text-left p-3">Date</th>
                        <th class="text-left p-3">Provider</th>
                        <th class="text-left p-3">Concept</th>
                        <th class="text-right p-3">Amount</th>
                        <th class="text-left p-3">Description</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($expenses as $expense)
                        <tr class="border-t">
                            <td class="p-3">
                                {{ \Carbon\Carbon::parse($expense->date)->format('d/m/Y') }}
                            </td>
                            <td class="p-3">
                                {{ $expense->provider->name ?? '—' }}
                            </td>
                            <td class="p-3">
                                {{ $expense->concept }}
                            </td>
                            <td class="p-3 text-right text-red-600 font-semibold">
                                ${{ number_format($expense->amount, 2) }}
                            </td>
                            <td class="p-3 text-gray-600">
                                {{ $expense->description }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

</div>
@endsection
