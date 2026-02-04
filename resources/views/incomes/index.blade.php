@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6">

    <h1 class="text-2xl font-bold mb-6">Incomes</h1>

    @if($incomes->isEmpty())
        <div class="bg-white border rounded p-6 text-gray-500">
            No incomes registered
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
                    @foreach($incomes as $income)
                        <tr class="border-t">
                            <td class="p-3">
                                {{ \Carbon\Carbon::parse($income->date)->format('d/m/Y') }}
                            </td>
                            <td class="p-3">
                                {{ $income->provider->name ?? '—' }}
                            </td>
                            <td class="p-3">
                                {{ $income->concept }}
                            </td>
                            <td class="p-3 text-right text-green-600 font-semibold">
                                ${{ number_format($income->amount, 2) }}
                            </td>
                            <td class="p-3 text-gray-600">
                                {{ $income->description }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

</div>
@endsection
