<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Persona;
use App\Models\Correo;
use App\Models\Telefono;
use App\Models\Usuario;
use App\Models\Rol;
use Illuminate\Support\Facades\Auth;
use App\Models\Expediente;

class PacienteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $usuario = Auth::user();

        if ($usuario->rol->nombreRol !== 'Paciente') {
            abort(403);
        }

        $persona = $usuario->persona;

        $expediente = Expediente::firstOrCreate([
            'persona_id' => $persona->id
        ]);

        $persona->load('correo', 'telefono');

        $citas = $expediente->citas()
            ->with('doctor.persona')
            ->orderBy('fechaHoraCita', 'desc')
            ->get();

        return view('paciente.index', compact('persona', 'expediente', 'citas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Paciente.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validar los datos del formulario
        $request->validate([
            'cedula' => 'required|unique:personas,cedula',
            'nombre' => 'required',
            'apellido1' => 'required',
            'apellido2' => 'nullable',
            'fecha_nacimiento' => 'required|date',
            'tipoSangre' => 'required',
            'correo' => 'required|email|unique:correos,correo',
            'descripCor' => 'nullable',
            'numeroTelefono' => 'required|unique:telefonos,numeroTelefono',
            'descripTel' => 'nullable',
            'username' => 'required|unique:usuarios,username',
            'password' => 'required|min:6|confirmed', // 'confirmed' valida que coincida con password_confirmation automáticamente
        ], [
            // Mensajes personalizados para campos únicos
            'cedula.unique' => 'Esta cédula ya se encuentra registrada.',
            'correo.unique' => 'Este correo electrónico ya está en uso.',
            'numeroTelefono.unique' => 'Este número de teléfono ya está registrado.',
            'username.unique' => 'El nombre de usuario ya está tomado.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
            'password.min' => 'La contraseña debe tener al menos 6 caracteres.',
        ]);

        try {

            $rolPaciente = Rol::where('nombreRol', 'Paciente')->first();
            
            $Persona = Persona::create([
                'cedula' => $request->cedula,
                'nombre' => $request->nombre,
                'apellido1' => $request->apellido1,
                'apellido2' => $request->apellido2,
                'fecha_nacimiento' => $request->fecha_nacimiento,
                'tipoSangre' => $request->tipoSangre,
            ]);

            Correo::create([
                'persona_id' => $Persona->id,
                'correo' => $request->correo,
                'descripCor' => $request->descripCor,
            ]);
            
            Telefono::create([
                'persona_id' => $Persona->id,
                'numeroTelefono' => $request->numeroTelefono,
                'descripTel' => $request->descripTel,
            ]);

            Usuario::create([
                'persona_id' => $Persona->id,
                'username' => $request->username,
                'password' => bcrypt($request->password),
                'rol_id' => $rolPaciente->id,
            ]);

            return redirect()->route('login')->with('success', 'Paciente registrado exitosamente');

        } catch (\Exception $e) {
            return dd($e->getMessage()); 
        }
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
        $paciente = Usuario::with('persona')
        ->whereHas('rol', function ($query) {
            $query->where('nombreRol', 'Paciente');
        })
        ->where('persona_id', $id)->firstOrFail();

        return view('paciente.edit', compact('paciente'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $usuario = Usuario::with('persona')
            ->whereHas('rol', function ($query) {
                $query->where('nombreRol', 'Paciente');
            })
            ->where('persona_id', $id)
            ->firstOrFail();

        $persona = $usuario->persona;

        try {

            $persona->update([
                'nombre' => $request->nombre,
                'apellido1' => $request->apellido1,
                'apellido2' => $request->apellido2,
                'fecha_nacimiento' => $request->fecha_nacimiento,
                'tipoSangre' => $request->tipoSangre,
            ]);

            $usuario->username = $request->username;

            if ($request->filled('password')) {
                $usuario->password = bcrypt($request->password);
            }

            $usuario->save();

            if ($persona->correo) {
                $persona->correo->update([
                    'correo' => $request->correo,
                    'descripCor' => $request->descripCor,
                ]);
            }

            if ($persona->telefono) {
                $persona->telefono->update([
                    'numeroTelefono' => $request->numeroTelefono,
                    'descripTel' => $request->descripTel,
                ]);
            }

            return redirect()->route('paciente.index')
                ->with('success', 'Paciente actualizado correctamente');

        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
