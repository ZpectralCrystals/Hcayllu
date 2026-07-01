<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Departamento extends Model
{
    use HasFactory;

    public $incrementing = false;

    protected $fillable = [
        'id', 'codigo', 'abreviatura', 'nombre', 'estado'
    ];
    
    public function provincias()
    {
        return $this->hasMany(Provincia::class, 'departamento_id');
    }
}
