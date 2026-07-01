<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Guardiania;
use App\Models\Guardiania_estado;
use App\Models\Proyecto;
use App\Models\Sede;
use App\Models\Area;
use App\Models\Categoria;
use App\Models\Turno;
use App\Models\Horario;
use App\Models\Empleado;
use App\Models\Proveedor;
use App\Models\Servicio_tipo;
use App\Models\Marcacion;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class AsistenciaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }    

    public function marcaciones(Request $request) 
    {
        $user = Auth::user();
        $proveedor_bloqueado_id = $user->asoc_tipo == 1 ? optional($user->empleado)->proveedor_id : null;
        $solo_lectura = $user->asoc_tipo == 1;

        $servicio_tipos = Servicio_tipo::where('estado', 1)->get();   
        $proveedores = Proveedor::where('estado', 1)
                        ->when($proveedor_bloqueado_id != null, function($query) use ($proveedor_bloqueado_id) {
                            $query->where('id', $proveedor_bloqueado_id);
                        })
                        ->get(); 
        $sedes = Sede::where('estado', 1)
                    ->when($proveedor_bloqueado_id != null, function($query) use ($proveedor_bloqueado_id) {
                        $query->where('proveedor_id', $proveedor_bloqueado_id);
                    })
                    ->get();  
        $horarios = Horario::where('estado', 1)->get();            
        $ahora = Carbon::now();
        return view('admin.asistencia.marcaciones', compact('servicio_tipos','ahora','proveedores','sedes','horarios','proveedor_bloqueado_id','solo_lectura'));
    }

    public function marcaciones_detalle(Request $request, $id) 
    {
        $marcacion = Marcacion::with(['empleado'=>['identidad_documento','area','categoria','turno','guardiania'],'empleado_programacion','servicio_tipo','proveedor','sede','horario','user'])->findOrFail($id);
        $user = Auth::user();

        if($user->asoc_tipo == 1 && $marcacion->proveedor_id != optional($user->empleado)->proveedor_id) {
            abort(403);
        }

        return view('admin.asistencia.marcaciones_detalle', compact('marcacion'));
    }

    public function rancho_frio(Request $request)
    {
        $proyectos = Proyecto::where('estado', 1)->get();    
        $sedes = Sede::where('asoc_tipo', 0)->where('estado', 1)->get();;//0:empresa, 1:proveedor
        $areas = Area::where('estado', 1)->get();   
        $categorias = Categoria::where('estado', 1)->get();  
        $turnos = Turno::where('estado', 1)->get();  
        $guardianias = Guardiania::where('estado', 1)->get();
        return view('admin.asistencia.rancho_frio', compact('proyectos', 'sedes', 'areas', 'categorias', 'turnos', 'guardianias'));
    }

    public function rancho_frio_registro(Request $request)
    {   
        $empleado_list = $request->has('empleado') ? $request->empleado : [];        
        $empleados = Empleado::with(['proyecto','sede','guardiania','turno'])->where('asoc_tipo', 0)->whereIn('id', $empleado_list)->get();
        $fecha_inicio = Carbon::parse($request->inicio);
        $fecha_final = Carbon::parse($request->final);
        $horarios = Horario::where('servicio_tipo_id', 2)->where('estado', 1)->get();//2:alimentacion  
        $proveedores = Proveedor::where('servicio_tipo_id', 2)->where('estado', 1)->get(); 
        $sedes = Sede::where('estado', 1)->get();  
           
        return view('admin.asistencia.rancho_frio_registro', compact('empleados','fecha_inicio','fecha_final','horarios','proveedores','sedes'));
    }


    public function restricciones(Request $request) 
    {
        $servicio_tipos = Servicio_tipo::where('estado', 1)->get();
        return view('admin.asistencia.restricciones', compact('servicio_tipos'));
    }

    public function atenciones(Request $request) 
    {
        $proyectos = Proyecto::where('estado', 1)->get();    
        $sedes = Sede::where('asoc_tipo', 0)->where('estado', 1)->get();;//0:empresa, 1:proveedor
        $areas = Area::where('estado', 1)->get();   
        $categorias = Categoria::where('estado', 1)->get();  
        $turnos = Turno::where('estado', 1)->get();  
        $guardianias = Guardiania::where('estado', 1)->get();

        return view('admin.asistencia.atenciones', compact('proyectos', 'sedes', 'areas', 'categorias', 'turnos', 'guardianias'));
    }

    public function atenciones_programada(Request $request, $id)
    {
        $empleado = Empleado::with(['identidad_documento','categoria','proyecto','sede','guardiania','turno'])->where('asoc_tipo', 0)->findOrFail($id);
        $estados = Guardiania_estado::where('estado',1)->get();
        return view('admin.asistencia.atenciones_empleado', compact('empleado','estados'));
    }
    
}
