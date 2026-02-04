<?php


namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Provider;

class ProviderController extends Controller
{
    public function index()
    {
        $providers = Provider::orderBy('name')->get();
        return view('providers.index', compact('providers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:providers,name',
        ]);

        \App\Models\Provider::create($request->only('name'));

        return redirect()->route('providers.index')
        ->with('success', 'Proveedor creado correctamente');
    }
}
