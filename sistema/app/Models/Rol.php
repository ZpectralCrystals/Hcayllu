<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rol extends Model
{
    use HasFactory;

    protected $table = 'roles';

    protected $fillable = [
        'nombre', 'descripcion', 'estado', 'user_id'
    ];

    public function users()
    {
        return $this->hasMany(User::class, 'rol_id');
    }

    public function privilegios()
    {
        return $this->hasMany(Privilegio::class, 'rol_id');
    }  

    public function modulos()
    {
        $privilegios = Privilegio::where('rol_id', $this->id)->with('submodulo.modulo')->get();
        //obtenemos solo los modulos en texto
        $mod_array = array();
        foreach ($privilegios as $privilegio) {
            $mod_text = $privilegio->submodulo->modulo->nombre;
            if(!in_array($mod_text, $mod_array))
                $mod_array[] = $mod_text;//array solo modulos
        }
        //obtenemos los submodulos para cada modulo
        $modulos = array();
        foreach ($mod_array as $mod_item) {
            $submodulos = array();
            foreach ($privilegios as $privilegio) {
                if($privilegio->submodulo->modulo->nombre == $mod_item)
                    $submodulos[] = $privilegio->submodulo->nombre;
            }
            $modulos[$mod_item] = $submodulos;
        }
        return $modulos;//["MODULOS"=>["SUBMODULO1","SUBMODULO2"]]
    }

    public function rolapp()
    {
        $result = "";
        $privilegios = Privilegio::where('rol_id', $this->id)->with('submodulo.modulo')->get();
        foreach ($privilegios as $privilegio) {
            if($privilegio->submodulo->nombre == "ASISTENCIA" && $privilegio->submodulo->modulo->nombre == "APP") {
                $result = "ASISTENCIA";
                break;
            } elseif($privilegio->submodulo->nombre == "ALIMENTACION" && $privilegio->submodulo->modulo->nombre == "APP") {
                $result = "ALIMENTACION";
                break;
            }
        }
        return $result;
    }
}
