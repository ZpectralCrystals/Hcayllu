<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Proveedor;
use App\Models\Empleado;
use App\Models\User;
use Validator;
use Auth;
use DataTables;

class ProveedorEmpleadoController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('auth');
    }
       
    public function listar(Request $request,$id)
    {
        $query = Empleado::with('identidad_documento')->where('asoc_tipo',1)->where('proveedor_id',$id);
        return DataTables::of($query)->toJson();
    }
    
    public function nuevo(Request $request)
    {
        //return "dddd";
        $user = Auth::user();
        $validator = Validator::make($request->all(), [
            'proveedor_id' => 'required',
            'documento_tipo_id' => 'required',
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
            //validar cliente misma empresa de usuario

            //
        $empleado=new Empleado;
        $empleado->proveedor_id=$request->proveedor_id;
        $empleado->identidad_documento_id=$request->documento_tipo_id;
        $empleado->nro_documento=$request->nro_documento;
        $empleado->nombre=$request->nombre;
        $empleado->apaterno=$request->apaterno;
        $empleado->amaterno=$request->amaterno;
        $empleado->telefono=$request->telefono;
        $empleado->tel_referencia=$request->telefono_ref;
        $empleado->correo=$request->correo;
        $empleado->departamento_id = $request->departamento_id != 0 ? $request->departamento_id : null;
        $empleado->provincia_id = $request->provincia_id != 0 ? $request->provincia_id : null;
        $empleado->distrito_id = $request->distrito_id != 0 ? $request->distrito_id : null;
        $empleado->direccion=$request->direccion;
        $empleado->dir_referencia=$request->direccion_ref;
        $empleado->sexo=$request->sexo;
        $empleado->civil=$request->civil;
        $empleado->nacimiento=$request->nacimiento;
        $empleado->sede_id=$request->sede_id != 0 ? $request->sede_id : null;
        $empleado->user_id=$user->id;
        $empleado->asoc_tipo=1; //1 Proveedor       
        $empleado->estado=$request->estado;
        if($empleado->save()) {
            return response()->json(['message'=>'Registrado correctamente'], 200);

        } else {
            return response()->json(['message'=>'No se pudo registrar la persona.'], 500);      
        }                      
        }
        catch (\Exception $e) {
            return response()->json(['message'=>$e->getMessage()], 500);
        }
    }
    public function modificar(Request $request,$id)
    {
        $user = Auth::user();
        $validator = Validator::make($request->all(), [
            'documento_tipo_id' => 'required',
            'nro_documento' => 'required',
            'nombre' => 'required',
            'apaterno' => 'required',
            'amaterno' => 'required',
            'estado' => 'required',
        ]);
    
        if ($validator->fails()) {
            return response()->json(['message'=>$validator->errors()], 500);
        }

        $empleado=Empleado::where('asoc_tipo',1)->find($id);        
        if (!$empleado) {
            return response()->json(['message' => 'Empleado no encontrada'], 404);
        }
        try 
        {   
            //validar cliente misma empresa de usuario

            //
        $empleado->identidad_documento_id=$request->documento_tipo_id;
            $empleado->nro_documento=$request->nro_documento;
            $empleado->nombre=$request->nombre;
            $empleado->apaterno=$request->apaterno;
            $empleado->amaterno=$request->amaterno;
            $empleado->telefono=$request->telefono;
            $empleado->tel_referencia=$request->telefono_ref;
            $empleado->correo=$request->correo;
            $empleado->departamento_id = $request->departamento_id != 0 ? $request->departamento_id : null;
            $empleado->provincia_id = $request->provincia_id != 0 ? $request->provincia_id : null;
            $empleado->distrito_id = $request->distrito_id != 0 ? $request->distrito_id : null;
            $empleado->direccion=$request->direccion;
            $empleado->dir_referencia=$request->direccion_ref;
            $empleado->sexo=$request->sexo;
            $empleado->civil=$request->civil;
            $empleado->nacimiento=$request->nacimiento;
            $empleado->sede_id=$request->sede_id != 0 ? $request->sede_id : null;
            $empleado->user_id=$user->id;
            $empleado->estado=$request->estado;

            if($empleado->save()) {
                //actualiza datos de los usuarios del empleado
                $n = strtoupper(substr(trim($empleado->nombre),0,1));
                $p = strtoupper(substr(trim($empleado->apaterno),0,1));                   
                User::where('empleado_id', $empleado->id)->update(['siglas' => $n.$p, 'apodo' => $n.'. '.$empleado->apaterno, 'nombre' => $empleado->nombre.' '.$empleado->apaterno.' '.$empleado->amaterno]);  
                           
                return response()->json(['message'=>'Registrado correctamente'], 200);
            } else {
                return response()->json(['message'=>'No se pudo registrar la persona.'], 500);      
            }                      
        }
        catch (\Exception $e) {
            return response()->json(['message'=>$e->getMessage()], 500);
        }
    }

    public function eliminar(Request $request, $id)
    {

        // Buscar el empleado con la cuenta de usuarios relacionados
        $empleado = Empleado::withCount('users')->where('asoc_tipo',1)->find($id);

        if ($empleado == null) {
            return response()->json(['message' => 'No se pudo encontrar el empleado.'], 404);
        }

        if ($empleado->users_count > 0) {
            // Eliminar los usuarios relacionados
            return response()->json(['message' => 'No se pudo eliminar el empleado, tiene cuenta de usuario.'], 500);

        }
        try {
            // Verificar si tiene usuarios relacionados

            // Eliminar el empleado
            if ($empleado->delete()) {
                return response()->json(['message' => 'Eliminado correctamente.'], 200);
            }

            return response()->json(['message' => 'No se pudo eliminar el empleado.'], 500);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error: ' . $e->getMessage()], 500);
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

        $result = Empleado::where('asoc_tipo', 1)//0:empresa, 1:proveedor, 2:visitante              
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
