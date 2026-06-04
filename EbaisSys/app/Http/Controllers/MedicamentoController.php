<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Medicamento;

class MedicamentoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $medicamentos = Medicamento::all();
        return view('medicamento.index', compact('medicamentos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('medicamento.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Medicamento::create([
            'nombreMedicamento' => $request->nombreMedicamento,
            'descripMedi' => $request->descripMedi,
        ]);
        return redirect()->route('medicamento.index')->with('success', 'Medicamento registrado exitosamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $medicamento = Medicamento::findOrFail($id);
        return view('medicamento.edit', compact('medicamento'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $medicamento = Medicamento::findOrFail($id);

	    $medicamento->update([
            'nombreMedicamento' => $request->nombreMedicamento,
            'descripMedi' => $request->descripMedi,
            'estado' => $request->estado,
        ]);

        return redirect()->route('medicamento.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $medicamento = Medicamento::findOrFail($id);
        $medicamento->delete();

        return redirect()->route('medicamento.index')->with('deleteMed', 'Medicamento eliminado');
    }
}
