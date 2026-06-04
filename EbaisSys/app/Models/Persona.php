<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Correo;
use App\Models\Telefono;
use Illuminate\Database\Eloquent\Factories\HasFactory; // Sirve para usar factories y generar datos de prueba
use App\Models\Usuario;
use App\Models\Expediente;

class Persona extends Model
{
    /* protected $table = 'personas'; No lo estoy usando porque es redundante, ya Laravel lo infiere automáticamente agregando plural al nombre del modelo */

    use HasFactory;

    protected $fillable = [
        'cedula',
        'nombre',
        'apellido1',
        'apellido2',
        'fecha_nacimiento',
        'tipoSangre',
    ];

    public function correo()
    {
        return $this->hasOne(Correo::class, 'persona_id', 'id'); // HasOne porque tiene un solo correo
    }

    public function telefono()
    {
        return $this->hasOne(Telefono::class, 'persona_id', 'id');
    }

    public function usuarios()
    {
        return $this->hasMany(Usuario::class);
    }

    public function usuarioDoctor()
    {
        return $this->hasOne(Usuario::class)
            ->whereHas('rol', function ($q) {
                $q->where('nombreRol', 'Doctor');
            });
    }

    public function expediente()
    {
        return $this->hasOne(Expediente::class);
    }
}