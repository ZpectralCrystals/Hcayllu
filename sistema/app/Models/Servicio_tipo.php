<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Servicio_tipo extends Model
{
    use HasFactory;

    public $incrementing = false;

    protected $fillable = [
        'id', 'abreviatura', 'nombre', 'descripcion', 'estado'
    ];  

}
