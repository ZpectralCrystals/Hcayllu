<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asistencia extends Model
{
    use HasFactory;

    protected $fillable = [
        'empleado_id', 
        'fecha',
        'guardiania_estado_id',
        'empleado_programacion_id',
        'observaciones',    
        'generado',     
        'user_id'
    ];

    protected $casts = [
        'fecha' => 'datetime'
    ];

    public function empleado()
    {
        return $this->belongsTo(Empleado::class, 'empleado_id');
    }

    public function guardiania_estado()
    {
        return $this->belongsTo(Guardiania_estado::class, 'guardiania_estado_id');
    }

    public function empleado_programacion()
    {
        return $this->belongsTo(Empleado_programacion::class, 'empleado_programacion_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
