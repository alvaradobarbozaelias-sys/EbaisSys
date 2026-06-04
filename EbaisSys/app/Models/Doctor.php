<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Doctor extends Model
{
    use HasFactory;

    protected $table = 'doctores'; // Aca es necesario especificar el nombre de la tabla si no sigue la convención de Laravel Doctors 

    protected $primaryKey = 'codigoMedico';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'codigoMedico',
        'especialidad',
        'persona_id',
    ];

    public function persona()
    {
        return $this->belongsTo(Persona::class);
    }

    public function rol()
    {
        return $this->belongsTo(Rol::class);
    }
}