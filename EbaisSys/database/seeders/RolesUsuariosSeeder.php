<?php

namespace Database\Seeders;

use App\Models\Rol;
use App\Models\Persona;
use App\Models\Usuario;
use App\Models\Correo;
use App\Models\Telefono;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class RolesUsuariosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = Rol::create([
            'nombreRol' => 'Administrador',
        ]);

        $Medico = Rol::create([
            'nombreRol' => 'Doctor',
        ]);

        $Paciente = Rol::create([
            'nombreRol' => 'Paciente',
        ]);

        $Persona = Persona::create([
            'cedula' => '501230456', 
            'nombre' => 'Elías',
            'apellido1' => 'Mora',
            'apellido2' => 'Cartín',
            'fecha_nacimiento' => '2000-05-15', 
            'tipoSangre' => 'O+'
        ]);

        Correo::create([
            'persona_id' => $Persona->id,
            'correo' => 'elias.mora@example.com',
            'descripCor' => '',
        ]);

        Telefono::create([
            'persona_id' => $Persona->id,
            'numeroTelefono' => '88888888',
            'descripTel' => '',
        ]);

        Usuario::create([
            'username' => 'admin',
            'password' => Hash::make('1234'),
            'persona_id' => $Persona->id,
            'rol_id' => $admin->id,
        ]);
    }
}