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
use App\Models\Empleado;
use App\Models\Servicio_tipo;
use Carbon\Carbon;

class ActividadController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }    

    public function turnos(Request $request) 
    {        
        return view('admin.actividades.turnos');
    }

    public function horarios(Request $request) 
    {
        $turnos = Turno::where('estado', 1)->whereIn('id', [1,2])->get();//1:diurno, 2:nocturno    
        $servicio_tipos = Servicio_tipo::where('estado', 1)->get();    
        return view('admin.actividades.horarios', compact('turnos','servicio_tipos'));
    }


    public function guardias(Request $request) 
    {
        $esperado = (int)config('app.esperado');//1 mes
        $ampliarse = Carbon::now()->addMonths($esperado);  
        $guardiania_lista = Guardiania::with('ultima_programacion')->where('estado', 1)->whereIn('id', [1,2,3])->orderBy('id')->get();//A,B,C      
        return view('admin.actividades.guardianias', compact('guardiania_lista','ampliarse'));
    }

    public function empleados(Request $request) 
    {      
        $proyectos = Proyecto::where('estado', 1)->get();    
        $sedes = Sede::where('asoc_tipo', 0)->where('estado', 1)->get();;//0:empresa, 1:proveedor
        $areas = Area::where('estado', 1)->get();   
        $categorias = Categoria::where('estado', 1)->get();  
        $turnos = Turno::where('estado', 1)->get();  
        $guardianias = Guardiania::where('estado', 1)->get();
        $esperado = (int)config('app.esperado');//1 mes
        $ampliarse = Carbon::now()->addMonths($esperado);  
        return view('admin.actividades.empleados', compact('proyectos', 'sedes', 'areas', 'categorias', 'turnos', 'guardianias','ampliarse'));
    }

    public function empleados_programacion(Request $request) 
    {
        $empleado_list = $request->has('empleado') ? $request->empleado : [];        
        $empleados = Empleado::with(['proyecto','sede','guardiania','turno'])->where('asoc_tipo', 0)->whereIn('id', $empleado_list)->get();
        return view('admin.actividades.empleado_programacion', compact('empleados'));
    }    
   

    public function visitante(Request $request) 
    {
        return view('admin.actividades.visitante');
    }

    public function visitante_programacion(Request $request, $id) 
    {
        $empleado = Empleado::where('asoc_tipo', 2)->findOrFail($id);//2:visitante
        $servicios = Servicio_tipo::where('estado', 1)->get();
        return view('admin.actividades.visitante_programacion', compact('empleado','servicios'));
    }  
    
    public function hospedaje_asignacion(Request $request)
    {
        $proyectos = Proyecto::where('estado', 1)->get();        
        $areas = Area::where('estado', 1)->get();
        $categorias = Categoria::where('estado', 1)->get();  
        $turnos = Turno::where('estado', 1)->get();  
        $guardianias = Guardiania::where('estado', 1)->get();

        return view('admin.actividades.hospedaje_asignacion', compact('proyectos','areas','categorias','turnos','guardianias'));
    }

}
