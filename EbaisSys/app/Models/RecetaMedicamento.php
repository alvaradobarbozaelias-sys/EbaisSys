<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RecetaMedicamento extends Model
{
    use HasFactory;

    protected $fillable = [
        'dosis', 
        'medicamento_id'
    ];

    public function medicamento()
    {
        return $this->belongsTo(Medicamento::class);
    }
}