<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Expediente;
use App\Models\Doctor;
use App\Models\CitaMedica;

class CitaMedicaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $usuario = Auth::user();

        $expediente = Expediente::where('persona_id', $usuario->persona->id)
            ->firstOrFail();

        $citas = $expediente->citas()
            ->with('doctor.persona')
            ->orderBy('fechaHoraCita', 'desc')
            ->get();

        return view('cita_medica.index', compact('citas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $usuario = Auth::user();

        if ($usuario->rol->nombreRol !== 'Paciente') {
            abort(403);
        }

        $doctores = Doctor::with('persona')->get();

        return view('cita_medica.create', compact('doctores'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $usuario = Auth::user();

        $expediente = Expediente::where('persona_id', $usuario->persona->id)
            ->firstOrFail();

        $request->validate([
            'doctor_codigoMedico' => 'required',
            'fechaHoraCita' => 'required',
            'motivo' => 'required|string|max:255',
        ]);

        CitaMedica::create([
            'fechaHoraCita' => $request->fechaHoraCita,
            'motivo' => $request->motivo,
            'estadoCM' => false,
            'doctor_codigoMedico' => $request->doctor_codigoMedico,
            'expediente_id' => $expediente->id,
            'usuario_id' => $usuario->id,
        ]);

        return redirect()->route('paciente.index')->with('success', 'Cita creada correctamente');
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
