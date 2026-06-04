<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Doctor;

class CitaMedica extends Model
{

    use HasFactory;
    
    protected $table = 'citas_medicas';

    protected $fillable = [
        'fechaHoraCita',
        'motivo',
        'estadoCM',
        'doctor_codigoMedico',
        'expediente_id',
        'usuario_id',
    ];

    public function doctor()
    {
        return $this->belongsTo(Doctor::class, 'doctor_codigoMedico', 'codigoMedico');
    }

    public function expediente()
    {
        return $this->belongsTo(Expediente::class);
    }

    public function usuario()
    {
        return $this->belongsTo(Usuario::class);
    }
}