<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Persona;
use App\Models\Correo;
use App\Models\Telefono;
use App\Models\Usuario;
use App\Models\Rol;

class AdministradorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('Administrador.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('administrador.create');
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
            'correo' => 'required|email|unique:correos,correo',
            'numeroTelefono' => 'required|unique:telefonos,numeroTelefono',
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

            $rolAdministrador = Rol::where('nombreRol', 'Administrador')->first();
            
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
                'rol_id' => $rolAdministrador->id,
            ]);

            return redirect()->route('administrador.listar')->with('success', 'Paciente registrado exitosamente');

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

    public function listar()
    {
        $administradores = Usuario::with('persona')->whereHas('rol', function ($query) {
            $query->where('nombreRol', 'Administrador');
        })->get();

        return view('Administrador.listar', compact('administradores'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $administrador = Usuario::whereHas('rol', function ($query) {
            $query->where('nombreRol', 'Administrador');
        })->findOrFail($id);

        return view('Administrador.edit', compact('administrador'));
    }

    /**
     * Update the specified resource in storage.
     */
    
    public function update(Request $request, string $id)
    {
        $usuario = Usuario::whereHas('rol', function ($q) {
            $q->where('nombreRol', 'Administrador');
        })->findOrFail($id);

        $persona = $usuario->persona;

        try {

            $persona->update([
                'cedula' => $request->cedula,
                'nombre' => $request->nombre,
                'apellido1' => $request->apellido1,
                'apellido2' => $request->apellido2,
                'fecha_nacimiento' => $request->fecha_nacimiento,
                'tipoSangre' => $request->tipoSangre,
            ]);

            Correo::updateOrCreate(
                ['persona_id' => $persona->id],
                [
                    'correo' => $request->correo,
                    'descripCor' => $request->descripCor,
                ]
            );

            Telefono::updateOrCreate(
                ['persona_id' => $persona->id],
                [
                    'numeroTelefono' => $request->numeroTelefono,
                    'descripTel' => $request->descripTel,
                ]
            );

            $usuario->username = $request->username;

            if ($request->filled('password')) {
                $usuario->password = bcrypt($request->password);
            }

            $usuario->save();

            return redirect()->route('dashboard.admin')
                ->with('successAdmin', 'Datos actualizados exitosamente');

        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $administrador = Persona::findOrFail($id);
        $administrador->delete();

        return redirect()->route('administrador.listar')->with('deleteAdm', 'Administrador eliminado');
    }
}