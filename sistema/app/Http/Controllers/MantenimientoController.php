<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Servicio_tipo;
use App\Models\Proveedor;
use App\Models\Provincia;
use App\Models\Distrito;
use App\Models\Departamento;
use App\Models\Identidad_documento;
use App\Models\Sede;
use App\Models\Proyecto;
use App\Models\Area;
use App\Models\Categoria;
use App\Models\Turno;
use App\Models\Guardiania;
use App\Models\Empleado;
use Auth;

class MantenimientoController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function proveedores(Request $request)
    {             
        $user = Auth::user();           
        $servicio_clases=Servicio_tipo::get();
        return view('admin.mantenimiento.proveedores',  compact('servicio_clases'));
    }
    public function empleados(Request $request,$id)
    {             
        $user = Auth::user(); 
        $proveedor=Proveedor::find($id);
        $departamentos=Departamento::get();
        $provincias=Provincia::get();
        $distritos=Distrito::get();    
        $documento_tipos=Identidad_documento::get();
        $sedes=Sede::where('proveedor_id',$id)->get();       
    return view('admin.mantenimiento.empleados',  compact('departamentos' ,'proveedor','provincias','distritos','documento_tipos','sedes'));
    }
    public function sedes(Request $request,$id)
    {             
        $user = Auth::user(); 
        $proveedor=Proveedor::find($id);
        $departamentos=Departamento::get();
        $provincias=Provincia::get();
        $distritos=Distrito::get();           
    return view('admin.mantenimiento.sedes',  compact('departamentos' ,'proveedor','provincias','distritos'));
    }
    //centro de costo/proyectos
    public function proyectos(Request $request)
    {             
        $user = Auth::user();           
        $servicio_clases=Servicio_tipo::get();
        return view('admin.mantenimiento.proyectos');
    }

    //Areas
    public function areas(Request $request)
    {             
        $user = Auth::user();           
        $servicio_clases=Servicio_tipo::get();
        return view('admin.mantenimiento.areas');
    }

    //Categorias
    public function categorias(Request $request)
    {             
        $user = Auth::user();           
        $servicio_clases=Servicio_tipo::get();
        return view('admin.mantenimiento.categorias');
    }
    //Sedes empresa
    public function empresa_sede(Request $request)
    {             
        $user = Auth::user();   
        $departamentos=Departamento::get();
        $provincias=Provincia::get();
        $distritos=Distrito::get();            
        $servicio_clases=Servicio_tipo::get();
        return view('admin.mantenimiento.empresa_sede',  compact('departamentos','provincias','distritos'));
    }

    //Empleado empresa
    public function empresa_empleado(Request $request)
    { 
        $identidad_documentos = Identidad_documento::where('estado', 1)->get();
        $departamentos = Departamento::where('estado', 1)->get();
        $provincias = Provincia::where('estado', 1)->get();
        $distritos = Distrito::where('estado', 1)->get();    
        $proyectos = Proyecto::where('estado', 1)->get();    
        $sedes = Sede::where('asoc_tipo', 0)->where('estado', 1)->get();;//0:empresa, 1:proveedor
        $areas = Area::where('estado', 1)->get();   
        $categorias = Categoria::where('estado', 1)->get();  
        $turnos = Turno::where('estado', 1)->get();  
        $guardianias = Guardiania::where('estado', 1)->get();        
        return view('admin.mantenimiento.empresa_empleados', compact('identidad_documentos','departamentos','provincias','distritos','proyectos','sedes','areas','categorias','turnos','guardianias'));
    }

    public function empresa_empleado_print(Request $request, $id)
    {
        $empleado = Empleado::with(['identidad_documento','area','categoria'])->where('asoc_tipo', 0)->whereNotNull('codigo')->findOrFail($id);
        $listado = [$empleado];       
        return view('print.tarjetaqr', compact('listado'));
    }

    public function empresa_print(Request $request)
    {
        $sede_id = $request->has('sede_id') ? $request->sede_id : 0;
        $proyecto_id = $request->has('proyecto_id') ? $request->proyecto_id : 0;
        $categoria_id = $request->has('categoria_id') ? $request->categoria_id : 0;
        $empleados = $request->has('empleados') ? $request->empleados : [];
        
        $query = Empleado::with(['identidad_documento','area','categoria'])->where('asoc_tipo', 0)->whereNotNull('codigo');//0:empresa

        if(count($empleados) > 0) {
            $query->whereIn('id', $empleados);
        } else {
            if($sede_id != 0) {
                $query->where('sede_id', $sede_id);
            }
    
            if($proyecto_id != 0) {
                $query->where('proyecto_id', $proyecto_id);
            }
    
            if($categoria_id != 0) {
                $query->where('categoria_id', $categoria_id);
            }
        }        

        $listado = $query->get();
        return view('print.tarjetaqr', compact('listado'));
    }

    public function visitantes(Request $request)
    {         
        return view('admin.mantenimiento.visitante');
    }

    public function empresa_visitante_print(Request $request, $id)
    {
        $empleado = Empleado::with(['identidad_documento'])->where('asoc_tipo', 2)->whereNotNull('codigo')->findOrFail($id);//2:visitante
        $listado = [$empleado];       
        return view('print.tarjetaqr', compact('listado'));
    }
  
}
