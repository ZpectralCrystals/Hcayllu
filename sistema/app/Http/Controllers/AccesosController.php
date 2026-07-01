<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Rol;
use App\Models\Modulo;
use App\Models\Privilegio;
use App\Models\User;

class AccesosController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }    

    public function roles(Request $request) 
    {
        return view('admin.accesos.roles');
    }

    public function privilegios(Request $request, $id) 
    {
        $rol = Rol::findOrFail($id);
        $modulos = Modulo::with('submodulos')->get();//VERIFICAR MODULOS CONTRATADOS
        $privilegios = Privilegio::where('rol_id',$rol->id)->get();
        return view('admin.accesos.privilegios', compact('rol','modulos','privilegios'));
    }

    public function usuarios(Request $request)
    {
        $roles = Rol::where('estado', 1)->get();
        return view('admin.accesos.usuarios',  compact('roles'));
    }
}
