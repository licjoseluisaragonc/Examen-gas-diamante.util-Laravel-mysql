@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6">
  <h1 class="text-2xl font-bold mb-4">Providers</h1>

  @if($providers->isEmpty())
    <p>No providers</p>
  @else
    <div class="bg-white border rounded">
      <table class="w-full text-sm">
        <thead class="bg-gray-100">
          <tr>
            <th class="text-left p-3">Name</th>
          </tr>
        </thead>
        <tbody>
          @foreach($providers as $p)
            <tr class="border-t">
              <td class="p-3">{{ $p->name }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @endif
</div>
@endsection
