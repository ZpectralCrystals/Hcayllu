<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Guardiania_programacion;
use App\Models\Empleado_programacion;
use App\Models\Asistencia;
use App\Models\Empleado;
use App\Models\Modulo;
use App\Models\Privilegio;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $user = Auth::user();

        if($user->rol_id !== null)        
            $modulos_list = $user->rol->modulos();        
        else
            $modulos_list = array();

        if($user->asoc_tipo == 1) {
            return redirect('admin/asistencia/marcaciones');
        }

        $ultimo_guardia = Guardiania_programacion::orderBy('fecha_fin', 'desc')->first();
        $ultima_empleado = Empleado_programacion::orderBy('fecha_fin', 'desc')->first();
        $ultimo_asistencia = Asistencia::orderBy('fecha', 'desc')->first();;

        return view('admin.index', compact('modulos_list','ultimo_guardia','ultima_empleado','ultimo_asistencia'));
    }

    public function perfil()
    {       
        $user = Auth::user();   
        if($user->rol_id !== null)        
            $modulos_list = $user->rol->modulos();        
        else
            $modulos_list = array();

        $empleado = Empleado::with(['identidad_documento','departamento','provincia','distrito'])->find($user->empleado_id);
        $modulos = Modulo::with(['submodulos' => function ($query) {
            $query->where('estado', 1);
        }])->where('estado', 1)->get();
        $privilegios = Privilegio::where('rol_id', $user->rol_id)->get();   
        return view('admin.perfil', compact('empleado','user','modulos','privilegios','modulos_list'));
    }

}
