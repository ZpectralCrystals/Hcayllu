<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Empleado;
use Validator;
use Auth;
use DataTables;

class VisitanteController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
       
    public function listar(Request $request)
    {        
        $query = Empleado::where('asoc_tipo', 2);//2:visitante     
        return DataTables::of($query)->toJson();
    }

    public function nuevo(Request $request)
    { 
        $validator = Validator::make($request->all(), [              
            'nombre' => 'required',
        ]);
    
        if ($validator->fails()) {
            return response()->json(['message'=>$validator->errors()], 500);
        }

        try 
        {   
            $user = Auth::user();
            
            $empleado= new Empleado;
            $empleado->asoc_tipo = 2;//2:visitante          
            $empleado->nombre = $request->nombre;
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
            'nombre' => 'required',           
        ]);

        if ($validator->fails()) {
            return response()->json(['message'=>$validator->errors()], 500);
        }

        try 
        {
            $empleado = Empleado::where('asoc_tipo', 2)->find($id);//2:visitante

            if($empleado)
            { 
                $empleado->nombre = $request->nombre;               
                $empleado->user_id = $user->id;
                $empleado->estado = $request->estado;

                if($empleado->save())
                    return response()->json(['message'=>'Actualizado correctamente'], 200);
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
        $empleado = Empleado::withCount('users')->where('asoc_tipo', 2)->find($id);//2:visitante
      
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
}
