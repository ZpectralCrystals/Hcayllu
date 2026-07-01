<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Marcacion;
use App\Models\Empleado;
use App\Models\Empleado_programacion;
use App\Exports\GenericoExport;
use App\Exports\MarcacionesExport;
use Maatwebsite\Excel\Facades\Excel;
use Auth;
use Validator;
use DataTables;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class MarcacionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }  

    private function proveedorAsignadoId()
    {
        $user = Auth::user();

        if($user == null || $user->asoc_tipo != 1) {
            return null;
        }

        return optional($user->empleado)->proveedor_id;
    }
    
    public function listar(Request $request)
    {       
        $proveedor_id = $request->has('proveedor_id') ?  $request->proveedor_id : 0;
        $servicio_tipo_id = $request->has('servicio_tipo_id') ?  $request->servicio_tipo_id : -1;
        $fecha_inicio = $request->has('fecha_inicio') ? Carbon::parse($request->fecha_inicio)->startOfDay() : Carbon::now()->startOfMonth()->startOfDay();
        $fecha_final = $request->has('fecha_final') ? Carbon::parse($request->fecha_final)->endOfDay() : Carbon::now()->endOfDay();

        $query = Marcacion::with(['empleado.identidad_documento', 'servicio_tipo', 'sede', 'proveedor', 'user'])
                    ->whereIn('asoc_tipo', [0, 2])//0:empresa, 1:proveedor, 2:visitante    
                    ->where('fecha', '>=', $fecha_inicio)
                    ->where('fecha', '<=', $fecha_final); 

        $proveedor_asignado_id = $this->proveedorAsignadoId();

        if($proveedor_asignado_id != null) {
            $query->where('proveedor_id', $proveedor_asignado_id);
        }
        else if($proveedor_id != 0) {
            $query->where('proveedor_id', $proveedor_id);
        }

        if($servicio_tipo_id != -1) {
            if($servicio_tipo_id == 0) {
                $query->whereNull('servicio_tipo_id');//asistencia
            } else {
                $query->where('servicio_tipo_id', $servicio_tipo_id);
            }            
        }

        $query->orderBy('fecha', 'desc');
    
        return DataTables::of($query)->toJson();
    }

    public function nuevo(Request $request)
    {
        if(Auth::user()->asoc_tipo == 1) {
            abort(403);
        }

        $validator = Validator::make($request->all(), [            
            'empleado_id' => 'required',          
            'servicio_tipo_id' => 'required',      
            'proveedor_id' => 'required',      
            'sede_id' => 'required',     
            'fecha' => 'required'            
        ]);
        if ($validator->fails()) {
            return response()->json(['message'=>$validator->errors()], 500);
        }

        $user = Auth::user();
       // return $request;
        try 
        { 
            $empleado = Empleado::where('id', $request->empleado_id)->first();
            if($empleado == null) {
                return response()->json(['message'=>'No se encontro el empleado'], 500);          
            }

            $fecha_inicio = Carbon::parse($request->fecha)->addDays(1)->startOfDay();
            $fecha_fin = Carbon::parse($request->fecha)->startOfDay();

            $programacion = Empleado_programacion::where('empleado_id', $empleado->id) 
                            ->where('asiste', 1)
                            ->whereDate('fecha_inicio', '<=', $fecha_inicio)
                            ->whereDate('fecha_fin', '>=', $fecha_fin)
                            ->first();
            
            if($programacion == null) {
                return response()->json(['message'=>'No se encontro programacion para el empleado en la fecha ingresada'], 500);          
            }
            
            $nuevo = new Marcacion;
            $nuevo->empleado_id = $empleado->id;
            $nuevo->empleado_programacion_id = $programacion->id;//solo referencia
            $nuevo->asoc_tipo =  $empleado->asoc_tipo;  
            $nuevo->servicio_tipo_id = $request->servicio_tipo_id != 0 ? $request->servicio_tipo_id : null; 
            $nuevo->proveedor_id = $request->proveedor_id != 0 ? $request->proveedor_id : null;
            $nuevo->sede_id = $request->sede_id;
            $nuevo->fecha = $request->fecha;
            $nuevo->valor_referencial = $request->valor_referencial;
            $nuevo->observaciones = $request->observaciones;
            $nuevo->horario_id = $request->horario_id != 0 ? $request->horario_id : null;
            $nuevo->user_id = $user->id;
            $nuevo->estado = 0;      

            if($nuevo->save()) {
                return response()->json(['message'=>'Actualizado correctamente'], 200);
            }
            else {
                return response()->json(['message'=>'No se pudo actualizar'], 500);                
            }
        }
        catch (\Exception $e) {
            return response()->json(['message'=>$e->getMessage()], 500);
        }
    }


    public function eliminar(Request $request, $id)
    {
        if(Auth::user()->asoc_tipo == 1) {
            abort(403);
        }

        $item = Marcacion::find($id);
      
        if($item == null)
            return response()->json(['message'=>'No se pudo encontrar'], 500);        

        try 
        {
            if($item->delete())
                return response()->json(['message'=>'Eliminado correctamente'], 200);
            else 
                return response()->json(['message'=>'No se pudo eliminar'], 500); 
        }
        catch (\Exception $e) {
            return response()->json(['message'=>$e->getMessage()], 500);
        }        
    }

    public function exportar(Request $request)
    {
        ini_set('memory_limit', '1024M');
        ini_set('display_errors', '0');
        error_reporting(E_ERROR | E_PARSE | E_CORE_ERROR | E_COMPILE_ERROR | E_USER_ERROR);
        set_error_handler(function ($level) {
            return in_array($level, [E_DEPRECATED, E_USER_DEPRECATED]);
        });
        set_time_limit(0);
        DB::disableQueryLog();

        $proveedor_id = $request->has('proveedor_id') ?  $request->proveedor_id : 0;
        $empleado_id = $request->has('empleado_id') ?  $request->empleado_id : 0;
        $servicio_tipo_id = $request->has('servicio_tipo_id') ?  $request->servicio_tipo_id : -1;
        $fecha_inicio = $request->has('fecha_inicio') ? Carbon::parse($request->fecha_inicio)->startOfDay() : Carbon::now()->startOfMonth()->startOfDay();
        $fecha_final = $request->has('fecha_final') ? Carbon::parse($request->fecha_final)->endOfDay() : Carbon::now()->endOfDay();

        $query = DB::table('marcaciones')
                    ->leftJoin('empleados', 'empleados.id', '=', 'marcaciones.empleado_id')
                    ->leftJoin('identidad_documentos', 'identidad_documentos.id', '=', 'empleados.identidad_documento_id')
                    ->leftJoin('categorias', 'categorias.id', '=', 'empleados.categoria_id')
                    ->leftJoin('areas', 'areas.id', '=', 'empleados.area_id')
                    ->leftJoin('servicio_tipos', 'servicio_tipos.id', '=', 'marcaciones.servicio_tipo_id')
                    ->leftJoin('sedes', 'sedes.id', '=', 'marcaciones.sede_id')
                    ->leftJoin('proveedores', 'proveedores.id', '=', 'marcaciones.proveedor_id')
                    ->leftJoin('users', 'users.id', '=', 'marcaciones.user_id')
                    ->whereIn('marcaciones.asoc_tipo', [0, 2])//0:empresa, 1:proveedor, 2:visitante
                    ->where('marcaciones.fecha', '>=', $fecha_inicio)
                    ->where('marcaciones.fecha', '<=', $fecha_final)
                    ->select([
                        DB::raw("CASE WHEN marcaciones.asoc_tipo = 0 THEN 'EMPLEADO' ELSE 'VISITANTE' END AS tipo"),
                        DB::raw("COALESCE(categorias.nombre, '-') AS categoria"),
                        DB::raw("COALESCE(identidad_documentos.abreviatura, '-') AS documento"),
                        'empleados.nro_documento AS numero',
                        'empleados.nombre AS nombre',
                        DB::raw("COALESCE(empleados.apaterno, '-') AS apellido_paterno"),
                        DB::raw("COALESCE(empleados.amaterno, '-') AS apellido_materno"),
                        DB::raw("COALESCE(areas.nombre, '-') AS area"),
                        DB::raw("COALESCE(empleados.cargo, '-') AS cargo"),
                        DB::raw("COALESCE(servicio_tipos.nombre, 'ASISTENCIA') AS servicio"),
                        DB::raw("CASE WHEN proveedores.id IS NOT NULL THEN CONCAT(proveedores.razon_social, ' - ', sedes.nombre) ELSE sedes.nombre END AS sede"),
                        DB::raw("DATE_FORMAT(marcaciones.fecha, '%d/%m/%Y %H:%i') AS fecha"),
                        DB::raw("CASE WHEN marcaciones.estado = 1 THEN 'APP' ELSE 'MANUAL' END AS estado"),
                        'users.nombre AS registrador',
                    ])
                    ->orderBy('marcaciones.fecha', 'desc');

        $proveedor_asignado_id = $this->proveedorAsignadoId();

        if($proveedor_asignado_id != null) {
            $query->where('marcaciones.proveedor_id', $proveedor_asignado_id);
        }
        else if($proveedor_id != 0) {
            $query->where('marcaciones.proveedor_id', $proveedor_id);
        }

        if($empleado_id != 0) {
            $query->where('marcaciones.empleado_id', $empleado_id);
        }

        if($servicio_tipo_id != -1) {
            if($servicio_tipo_id == 0) {
                $query->whereNull('marcaciones.servicio_tipo_id');//asistencia
            } else {
                $query->where('marcaciones.servicio_tipo_id', $servicio_tipo_id);
            }            
        }

        $ahora = Carbon::now();
    
        return Excel::download(new MarcacionesExport($query), 'MARCACIONES-'.$ahora->format('YmdHi').'.xlsx');
    }
}
