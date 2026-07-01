<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Turno;
use DataTables;
use Validator;

class TurnoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
   
    public function listar(Request $request)
    {       
        $query = Turno::withCount('horarios');
        return DataTables::of($query)->toJson();
    }

    public function nuevo(Request $request)
    {
        $user = Auth::user();

        $validator = Validator::make($request->all(), [                               
            'nombre' => 'required',
            'abreviatura' => 'required',             
            'estado' => 'required',
        ]);
    
        if ($validator->fails()) {
            return response()->json(['message'=>$validator->errors()], 500);
        }

        try 
        {        
          
            $item = new Turno;           
            $item->nombre = $request->nombre;
            $item->abreviatura = $request->abreviatura;
            $item->descripcion = $request->descripcion;            
            $item->user_id = $user->id;
            $item->estado = $request->estado;

            if($item->save())
                return response()->json(['message'=>'Registrado correctamente'], 200);
            else 
                return response()->json(['message'=>'No se pudo registrar'], 500);            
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
            'abreviatura' => 'required',
            'estado' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['message'=>$validator->errors()], 500);
        }

        try 
        {
            $item = Turno::find($id);   

            if($item)
            {
                $item->nombre = $request->nombre;
                $item->abreviatura = $request->abreviatura;
                $item->descripcion = $request->descripcion;                
                $item->user_id = $user->id;
                $item->estado = $request->estado;

                if($item->save())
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
        $turno = Turno::withCount('horarios')->find($id);
      
        if($turno == null)
            return response()->json(['message'=>'No se pudo encontrar'], 500);

        
        if($turno->horarios_count > 0)
            return response()->json(['message'=>'El turno tiene horarios registrados'], 500);
              
        try 
        {
            if($turno->delete())
                return response()->json(['message'=>'Eliminado correctamente'], 200);
            else 
                return response()->json(['message'=>'No se pudo eliminar'], 500); 
        }
        catch (\Exception $e) {
            return response()->json(['message'=>$e->getMessage()], 500);
        }        
    }
}
