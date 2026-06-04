<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RecetaGeneral extends Model
{
    use HasFactory;

    protected $table = 'recetas_generales';

    protected $fillable = [
        'fechaReceta',
        'notas',
        'estadoReceta',
        'consulta_id',
        'recetas_medicamentos_id',
    ];

    public function consulta()
    {
        return $this->belongsTo(Consulta::class);
    }

    public function recetaMedicamento()
    {
        return $this->belongsTo(RecetaMedicamento::class, 'recetas_medicamentos_id');
    }
}