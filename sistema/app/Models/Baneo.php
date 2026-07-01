<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Baneo extends Model
{
    use HasFactory;

    protected $fillable = [
        'empleado_id', 
        'servicio_tipo_id',
        'fecha_inicio',
        'fecha_fin',
        'observaciones',        
        'user_id'
    ];

    protected $casts = [
        'fecha_inicio' => 'datetime',
        'fecha_fin' => 'datetime',
    ];

    public function empleado()
    {
        return $this->belongsTo(Empleado::class, 'empleado_id');
    }

    public function servicio_tipo()
    {
        return $this->belongsTo(Servicio_tipo::class, 'servicio_tipo_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
