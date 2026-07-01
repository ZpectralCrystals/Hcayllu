<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Empleado;
use App\Models\User;
use Validator;
use Auth;
use DataTables;

class EmpresaEmpleadoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
       
    public function listar(Request $request)
    {   
        $guardiania_id = $request->has('guardiania_id') ? $request->guardiania_id : 0;
        $proyecto_id = $request->has('proyecto_id') ? $request->proyecto_id : 0;
        $categoria_id = $request->has('categoria_id') ? $request->categoria_id : 0;
        $turno_id = $request->has('turno_id') ? $request->turno_id : 0;
        
        $query = Empleado::with([
            'identidad_documento',
            'departamento',           
            'sede',
            'area',
            'categoria',
            'proyecto',
            'turno',
            'guardiania'
        ])->where('asoc_tipo', 0);//0:empresa

        if($guardiania_id != 0) {
            $query->where('guardiania_id', $guardiania_id);
        }

        if($proyecto_id != 0) {
            $query->where('proyecto_id', $proyecto_id);
        }

        if($categoria_id != 0) {
            $query->where('categoria_id', $categoria_id);
        }

         if($turno_id != 0) {
            $query->where('turno_id', $turno_id);
        }

        return DataTables::of($query)->toJson();
    }

    public function nuevo(Request $request)
    { 
        $validator = Validator::make($request->all(), [  
            'proyecto_id' => 'required',
            'sede_id' => 'required',     
            'turno_id' => 'required', 
            'guardiania_id' => 'required',    
            'identidad_documento_id' => 'required',
            'nro_documento' => 'required',
            'nombre' => 'required',
            'apaterno' => 'required',
            'amaterno' => 'required',
            'estado' => 'required',
        ]);
    
        if ($validator->fails()) {
            return response()->json(['message'=>$validator->errors()], 500);
        }

        try 
        {   
            $user = Auth::user();

            $existe = Empleado::where('asoc_tipo', 0)->where('nro_documento', $request->nro_documento)->exists();

            if($existe) {
                return response()->json(['message'=>'Ya existe un empleado con el mismo número de documento.'], 500);      
            }
            
            $empleado= new Empleado;
            $empleado->asoc_tipo = 0;//0:empresa            
            $empleado->identidad_documento_id = $request->identidad_documento_id;
            $empleado->nro_documento = $request->nro_documento;
            $empleado->nombre = $request->nombre;
            $empleado->apaterno = $request->apaterno;
            $empleado->amaterno = $request->amaterno;
            $empleado->telefono = $request->telefono;
            $empleado->tel_referencia = $request->tel_referencia;
            $empleado->correo = $request->correo;
            $empleado->departamento_id = $request->departamento_id != 0 ? $request->departamento_id : null;
            $empleado->provincia_id = $request->provincia_id != 0 ? $request->provincia_id : null;
            $empleado->distrito_id = $request->distrito_id != 0 ? $request->distrito_id : null;
            $empleado->direccion = $request->direccion;
            $empleado->dir_referencia = $request->dir_referencia;
            $empleado->sexo = $request->sexo;
            $empleado->civil = $request->civil;
            $empleado->nacimiento = $request->nacimiento;
            //
            $empleado->proyecto_id = $request->proyecto_id;
            $empleado->sede_id = $request->sede_id;
            $empleado->area_id = $request->area_id != 0 ? $request->area_id : null;
            $empleado->categoria_id = $request->categoria_id != 0 ? $request->categoria_id : null;
            $empleado->cargo = $request->cargo;
            $empleado->turno_id = $request->turno_id;
            $empleado->guardiania_id = $request->guardiania_id;
            $empleado->fecha_inicio = $request->fecha_inicio;
            $empleado->fecha_fin = $request->fecha_fin;
            $empleado->user_id = $user->id;
            $empleado->estado = $request->estado;
            
            if($empleado->save()) {
                //genera un codigo unico para el empleado
                $empleado->codigo = str_pad((string)$empleado->id, 6, "0", STR_PAD_LEFT).uniqid(true);
                $empleado->save();

                return response()->json(['message'=>'Registrado correctamente'], 200);
            } else {
                return response()->json(['message'=>'No se pudo registrar la persona.'], 500);      
            }                      
        }
        catch (\Exception $e) {
            return response()->json(['message'=>$e->getMessage()], 500);
        }
    }

    public function modificar(Request $request, $id)
    {
        $user = Auth::user();

        $validator = Validator::make($request->all(), [ 
            'proyecto_id' => 'required',
            'sede_id' => 'required',     
            'turno_id' => 'required', 
            'guardiania_id' => 'required',    
            'identidad_documento_id' => 'required',
            'nro_documento' => 'required',
            'nombre' => 'required',
            'apaterno' => 'required',
            'amaterno' => 'required',
            'estado' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['message'=>$validator->errors()], 500);
        }

        try 
        {
            $empleado = Empleado::where('asoc_tipo', 0)->find($id);

            if($empleado)
            {             
                $empleado->identidad_documento_id = $request->identidad_documento_id;
                $empleado->nro_documento = $request->nro_documento;
                $empleado->nombre = $request->nombre;
                $empleado->apaterno = $request->apaterno;
                $empleado->amaterno = $request->amaterno;
                $empleado->telefono = $request->telefono;
                $empleado->tel_referencia = $request->tel_referencia;
                $empleado->correo = $request->correo;
                $empleado->departamento_id = $request->departamento_id != 0 ? $request->departamento_id : null;
                $empleado->provincia_id = $request->provincia_id != 0 ? $request->provincia_id : null;
                $empleado->distrito_id = $request->distrito_id != 0 ? $request->distrito_id : null;
                $empleado->direccion = $request->direccion;
                $empleado->dir_referencia = $request->dir_referencia;
                $empleado->sexo = $request->sexo;
                $empleado->civil = $request->civil;
                $empleado->nacimiento = $request->nacimiento;
                //
                $empleado->proyecto_id = $request->proyecto_id;
                $empleado->sede_id = $request->sede_id;
                $empleado->area_id = $request->area_id != 0 ? $request->area_id : null;
                $empleado->categoria_id = $request->categoria_id != 0 ? $request->categoria_id : null;
                $empleado->cargo = $request->cargo;
                $empleado->turno_id = $request->turno_id;
                $empleado->guardiania_id = $request->guardiania_id;
                $empleado->fecha_inicio = $request->fecha_inicio;
                $empleado->fecha_fin = $request->fecha_fin;
                $empleado->user_id = $user->id;
                $empleado->estado = $request->estado;

                if($empleado->save()) {
                    //actualiza datos de los usuarios del empleado        
                    $n = strtoupper(substr(trim($empleado->nombre),0,1));
                    $p = strtoupper(substr(trim($empleado->apaterno),0,1));                   
                    User::where('empleado_id', $empleado->id)->update(['siglas' => $n.$p, 'apodo' => $n.'. '.$empleado->apaterno, 'nombre' => $empleado->nombre.' '.$empleado->apaterno.' '.$empleado->amaterno]);  
               
                    return response()->json(['message'=>'Actualizado correctamente'], 200);
                }
                else 
                    return response()->json(['message'=>'No se pudo actualizar'], 500);                
            }
            else
                return response()->json(['message'=>'No se pudo encontrar'], 500);
        }
        catch (\Exception $e) {
            return response()->json(['message'=>$e->getMessage()], 500);
        }
    }

    public function eliminar(Request $request, $id)
    {
        $empleado = Empleado::withCount('users')->where('asoc_tipo', 0)->find($id);
      
        if($empleado == null)
            return response()->json(['message'=>'No se pudo encontrar'], 500);
        
        if($empleado->users_count > 0)
            return response()->json(['message'=>'El empleado tiene usuarios registrados'], 500);
       
        try 
        {
            if($empleado->delete())
                return response()->json(['message'=>'Eliminado correctamente'], 200);
            else 
                return response()->json(['message'=>'No se pudo eliminar'], 500); 
        }
        catch (\Exception $e) {
            return response()->json(['message'=>$e->getMessage()], 500);
        }        
    }

    public function buscar(Request $request)
    { 
        $validator = Validator::make($request->all(), [
            'term' => 'required'
        ]);
    
        if ($validator->fails()) {
            return response()->json(['message'=>$validator->errors()], 500);
        }

        $user = Auth::user();
        $term = $request->input('term');

        $result = Empleado::where('asoc_tipo', 0)//0:empresa, 1:proveedor, 2:visitante              
                ->where('estado', 1)
                ->where(function ($query) use ($term) {
                    $query->where('nro_documento','like', '%'.$term.'%')                        
                        ->orWhere('nombre','like', '%'.$term.'%')
                        ->orWhere('apaterno','like', '%'.$term.'%')
                        ->orWhere('amaterno','like', '%'.$term.'%');
                })->limit(10)->get();     
                                 
        return response()->json($result, 200);
    }

    public function buscar_detallado(Request $request)
    { 
        $validator = Validator::make($request->all(), [
            'texto' => 'required'
        ]);
    
        if ($validator->fails()) {
            return response()->json(['message'=>$validator->errors()], 500);
        }
       
        $texto = $request->input('texto');

        $result = Empleado::with(['identidad_documento','proyecto','sede','guardiania','turno'])
                ->where('asoc_tipo', 0)//0:empresa, 1:proveedor, 2:visitante              
                ->where('estado', 1)
                ->where(function ($query) use ($texto) {
                    $query->where('nro_documento','like', '%'.$texto.'%')                        
                        ->orWhere('nombre','like', '%'.$texto.'%')
                        ->orWhere('apaterno','like', '%'.$texto.'%')
                        ->orWhere('amaterno','like', '%'.$texto.'%');
                })->limit(20)->get();     
                                 
        return response()->json($result, 200);
    }

    public function buscar_general(Request $request)
    { 
        $validator = Validator::make($request->all(), [
            'term' => 'required'
        ]);
    
        if ($validator->fails()) {
            return response()->json(['message'=>$validator->errors()], 500);
        }

        $user = Auth::user();
        $term = $request->input('term');

        $result = Empleado::whereIn('asoc_tipo', [0, 2])//0:empresa, 1:proveedor, 2:visitante              
                ->where('estado', 1)
                ->where(function ($query) use ($term) {
                    $query->where('nro_documento','like', '%'.$term.'%')                        
                        ->orWhere('nombre','like', '%'.$term.'%')
                        ->orWhere('apaterno','like', '%'.$term.'%')
                        ->orWhere('amaterno','like', '%'.$term.'%');
                })->limit(10)->get();     
                                 
        return response()->json($result, 200);
    }
}
