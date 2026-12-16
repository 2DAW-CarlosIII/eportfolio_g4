<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModuloFormativo extends Model
{
    protected $table = 'modulos_formativos';

    protected $fillable = [
        'ciclo_formativo_id', 'nombre', 'codigo', 'horas_totales',
        'curso_escolar', 'centro', 'docente_id', 'descripcion',
    ];

    public function estudiantes(){
        return $this->belongsToMany(User::class, 'matriculas', 'modulo_formativo_id', 'estudiante_id')->withTimestamps();    
    }
}
