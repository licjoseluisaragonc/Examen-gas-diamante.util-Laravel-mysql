<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Gas Diamante') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900">
    <nav class="bg-white border-b">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
            <a href="{{ route('utilities.index') }}" class="font-bold">Gas Diamante</a>
            <div class="flex gap-4 text-sm">
                <a class="hover:underline" href="{{ route('utilities.index') }}">Utilities</a>
                <a class="hover:underline" href="{{ route('providers.index') }}">Providers</a>
                <a class="hover:underline" href="{{ route('incomes.index') }}">Incomes</a>
                <a class="hover:underline" href="{{ route('expenses.index') }}">Expenses</a>
            </div>
        </div>
    </nav>

    <main class="py-6">
        @yield('content')
    </main>
</body>
</html>
