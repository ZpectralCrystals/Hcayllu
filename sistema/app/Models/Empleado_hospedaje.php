<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Empleado_hospedaje extends Model
{
    use HasFactory;

    public $incrementing = false;
    
    protected $fillable = [
        'empleado_id', 'proveedor_id', 'servicio_tipo_id'
    ];   

    public function empleado()
    {
        return $this->belongsTo(Empleado::class, 'empleado_id');
    }

    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class, 'proveedor_id');
    }

}
