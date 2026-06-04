<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Doctor;
use App\Models\Persona;
use App\Models\Correo;
use App\Models\Telefono;
use App\Models\Usuario;
use App\Models\Rol;

class DoctorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $doctores = Doctor::with('persona.usuarioDoctor')->get();
        return view('doctor.index', compact('doctores'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('doctor.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $persona = Persona::where('cedula', $request->cedula)->first();

        if (!$persona) {

            $persona = Persona::create([
                'cedula' => $request->cedula,
                'nombre' => $request->nombre,
                'apellido1' => $request->apellido1,
                'apellido2' => $request->apellido2,
                'fecha_nacimiento' => $request->fecha_nacimiento,
                'tipoSangre' => $request->tipoSangre,
            ]);

            Correo::create([
                'persona_id' => $persona->id,
                'correo' => $request->correo,
                'descripCor' => $request->descripCor,
            ]);
            
            Telefono::create([
                'persona_id' => $persona->id,
                'numeroTelefono' => $request->numeroTelefono,
                'descripTel' => $request->descripTel,
            ]);
        }

        $rolDoctor = Rol::where('nombreRol', 'Doctor')->first();

        Usuario::create([
            'persona_id' => $persona->id,
            'username' => $request->username,
            'password' => bcrypt($request->password),
            'rol_id' => $rolDoctor->id,
        ]);

        Doctor::create([
            'persona_id' => $persona->id,
            'codigoMedico' => $request->codigoMedico,
            'especialidad' => $request->especialidad,
        ]);

        return redirect()->route('doctor.index')
            ->with('success', 'Doctor registrado exitosamente');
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
        $doctor = Doctor::with('persona.usuarios.rol')->findOrFail($id);
        return view('doctor.edit', compact('doctor'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $doctor = Doctor::with('persona.usuarios.rol')->findOrFail($id);
        $persona = $doctor->persona;

        $doctor->update([
            'codigoMedico' => $request->codigoMedico,
            'especialidad' => $request->especialidad,
        ]);

        $usuarioDoctor = $persona->usuarioDoctor;

        if ($usuarioDoctor) {
            $usuarioDoctor->username = $request->username;

            if ($request->filled('password')) {
                $usuarioDoctor->password = bcrypt($request->password);
            }

            $usuarioDoctor->save();
        }

        return redirect()->route('doctor.index')
            ->with('success', 'Doctor actualizado correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $doctor = Doctor::with('persona.usuarios.rol')->findOrFail($id);
        $persona = $doctor->persona;

        $usuarioDoctor = $persona->usuarios()
            ->whereHas('rol', function ($q) {
                $q->where('nombreRol', 'Doctor');
            })
            ->first();

        if ($usuarioDoctor) {
            $usuarioDoctor->delete();
        }

        $doctor->delete();

        return redirect()->route('doctor.index')->with('success', 'Doctor eliminado completamente');
    }
}
