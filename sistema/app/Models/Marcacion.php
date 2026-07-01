<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Marcacion extends Model
{
    use HasFactory;

    protected $table = 'marcaciones';

    protected $fillable = [
        'empleado_id', 
        'empleado_programacion_id',
        'asoc_tipo',
        'servicio_tipo_id',
        'proveedor_id',
        'sede_id',
        'fecha',
        'valor_referencial', 
        'observaciones', 
        'imagen_referencial',
        'horario_id',
        'user_id',
        'estado'
    ];

    protected $casts = [
        'fecha' => 'datetime'
    ];

    public function empleado()
    {
        return $this->belongsTo(Empleado::class, 'empleado_id');
    }

    public function empleado_programacion()
    {
        return $this->belongsTo(Empleado_programacion::class, 'empleado_programacion_id');
    }

    public function servicio_tipo()
    {
        return $this->belongsTo(Servicio_tipo::class, 'servicio_tipo_id');
    }

    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class, 'proveedor_id');
    }

    public function sede()
    {
        return $this->belongsTo(Sede::class, 'sede_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function horario()
    {
        return $this->belongsTo(Horario::class, 'horario_id');
    }

}
