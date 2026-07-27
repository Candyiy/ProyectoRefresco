<?php

namespace App\Http\Controllers;

use App\Models\Preventa;
use Illuminate\Http\Request;

class PreventaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $preventas = Preventa::all();
        return view('preventas.index', compact('preventas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('preventas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'fecha' => 'required|date',
            'total' => 'required|numeric',
            'estado' => 'required|string|max:255',
        ]);

        Preventa::create($request->all());

        return redirect()->route('preventas.index')
                         ->with('success', 'Preventa creada exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Preventa $preventa)
    {
        return view('preventas.show', compact('preventa'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Preventa $preventa)
    {
        return view('preventas.edit', compact('preventa'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Preventa $preventa)
    {
        $request->validate([
            'fecha' => 'required|date',
            'total' => 'required|numeric',
            'estado' => 'required|string|max:255',
        ]);

        $preventa->update($request->all());

        return redirect()->route('preventas.index')
                         ->with('success', 'Preventa actualizada exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Preventa $preventa)
    {
        $preventa->delete();

        return redirect()->route('preventas.index')
                         ->with('success', 'Preventa eliminada exitosamente.');
    }
}
