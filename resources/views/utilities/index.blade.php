@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-6">

  <h1 class="text-2xl font-bold mb-6">Utilities</h1>

  <!-- Filtros -->
  <form method="GET" class="bg-white border rounded p-4 mb-6">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
      <div>
        <label class="text-sm font-medium">Provider</label>
        <select name="provider_id" class="mt-1 w-full border rounded px-3 py-2">
          <option value="">-- All --</option>
          @foreach($providersList as $p)
            <option value="{{ $p->id }}" @selected(($filters['provider_id'] ?? '') == $p->id)>{{ $p->name }}</option>
          @endforeach
        </select>
      </div>

      <div>
        <label class="text-sm font-medium">From</label>
        <input type="date" name="from" value="{{ $filters['from'] ?? '' }}" class="mt-1 w-full border rounded px-3 py-2">
      </div>

      <div>
        <label class="text-sm font-medium">To</label>
        <input type="date" name="to" value="{{ $filters['to'] ?? '' }}" class="mt-1 w-full border rounded px-3 py-2">
      </div>

      <div class="flex items-end gap-2">
        <button class="px-4 py-2 bg-black text-white rounded" type="submit">Apply</button>
        <a class="px-4 py-2 border rounded" href="{{ route('utilities.index') }}">Clear</a>
      </div>
    </div>
  </form>

  <!-- Resumen -->
  <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div class="bg-white border rounded p-4">
      <div class="text-sm text-gray-500">Total incomes</div>
      <div class="text-2xl font-bold">${{ number_format($totalIncomes, 2) }}</div>
    </div>
    <div class="bg-white border rounded p-4">
      <div class="text-sm text-gray-500">Total expenses</div>
      <div class="text-2xl font-bold">${{ number_format($totalExpenses, 2) }}</div>
    </div>
    <div class="bg-white border rounded p-4">
      <div class="text-sm text-gray-500">Gross utility</div>
      <div class="text-2xl font-bold {{ $utility >= 0 ? 'text-green-600' : 'text-red-600' }}">
        ${{ number_format($utility, 2) }}
      </div>
    </div>
  </div>

  <!-- Tabla por proveedor -->
  <div class="bg-white border rounded overflow-hidden">
    <table class="w-full text-sm">
      <thead class="bg-gray-100">
        <tr>
          <th class="text-left p-3">Provider</th>
          <th class="text-right p-3">Incomes</th>
          <th class="text-right p-3">Expenses</th>
          <th class="text-right p-3">Utility</th>
          <th class="text-right p-3 w-28">Detail</th>
        </tr>
      </thead>
      <tbody>
      @forelse($providers as $p)
        <tr class="border-t">
          <td class="p-3 font-medium">{{ $p->name }}</td>
          <td class="p-3 text-right">${{ number_format($p->total_incomes, 2) }}</td>
          <td class="p-3 text-right">${{ number_format($p->total_expenses, 2) }}</td>
          <td class="p-3 text-right {{ $p->utility >= 0 ? 'text-green-600' : 'text-red-600' }}">
            ${{ number_format($p->utility, 2) }}
          </td>
          <td class="p-3 text-right">
            <button class="underline" type="button" onclick="toggleDetails({{ $p->id }})">Ver/Ocultar</button>
          </td>
        </tr>

        <!-- Detalle -->
        <tr id="details-{{ $p->id }}" class="border-t hidden bg-gray-50">
          <td class="p-3" colspan="5">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <div class="font-semibold mb-2">Incomes</div>
                <div class="border rounded bg-white overflow-hidden">
                  <table class="w-full text-xs">
                    <thead class="bg-gray-100">
                      <tr>
                        <th class="text-left p-2">Date</th>
                        <th class="text-right p-2">Amount</th>
                        <th class="text-left p-2">Desc</th>
                      </tr>
                    </thead>
                    <tbody>
                      @forelse($p->incomes as $i)
                      <tr class="border-t">
                        <td class="p-2">{{ $i->date }}</td>
                        <td class="p-2 text-right">${{ number_format($i->amount, 2) }}</td>
                        <td class="p-2">{{ $i->description }}</td>
                      </tr>
                      @empty
                      <tr><td class="p-2 text-gray-500" colspan="3">No incomes</td></tr>
                      @endforelse
                    </tbody>
                  </table>
                </div>
              </div>

              <div>
                <div class="font-semibold mb-2">Expenses</div>
                <div class="border rounded bg-white overflow-hidden">
                  <table class="w-full text-xs">
                    <thead class="bg-gray-100">
                      <tr>
                        <th class="text-left p-2">Date</th>
                        <th class="text-right p-2">Amount</th>
                        <th class="text-left p-2">Desc</th>
                      </tr>
                    </thead>
                    <tbody>
                      @forelse($p->expenses as $e)
                      <tr class="border-t">
                        <td class="p-2">{{ $e->date }}</td>
                        <td class="p-2 text-right">${{ number_format($e->amount, 2) }}</td>
                        <td class="p-2">{{ $e->description }}</td>
                      </tr>
                      @empty
                      <tr><td class="p-2 text-gray-500" colspan="3">No expenses</td></tr>
                      @endforelse
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </td>
        </tr>
      @empty
        <tr class="border-t">
          <td class="p-3 text-gray-500" colspan="5">No providers</td>
        </tr>
      @endforelse
      </tbody>
    </table>
  </div>

</div>

<script>
function toggleDetails(id) {
  const row = document.getElementById('details-' + id);
  if (row) row.classList.toggle('hidden');
}
</script>
@endsection
