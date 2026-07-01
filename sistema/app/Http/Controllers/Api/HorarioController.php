<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Horario;
use DataTables;
use Validator;

class HorarioController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
   
    public function listar(Request $request)
    {       
        $query = Horario::with(['servicio_tipo','turno']);

        $turno_id = $request->has('turno_id') ? $request->turno_id : 0;
        $servicio_tipo_id = $request->has('servicio_tipo_id') ? $request->servicio_tipo_id : -1;

        if($turno_id != 0) {
            $query->where('turno_id', $turno_id);
        }

        if($servicio_tipo_id != -1) {
            if($servicio_tipo_id != 0) {
                $query->where('servicio_tipo_id', $servicio_tipo_id);
            } else {
                $query->whereNull('servicio_tipo_id');
            }
        }

        return DataTables::of($query)->toJson();
    }

    public function nuevo(Request $request)
    {
        $user = Auth::user();

        $validator = Validator::make($request->all(), [  
            'turno_id' => 'required',   
            'servicio_tipo_id' => 'required',                      
            'nombre' => 'required',
            'abreviatura' => 'required',  
            'hora_inicio' => 'required|date_format:H:i:s',
            'hora_fin' => 'required|date_format:H:i:s',
            'estado' => 'required',
        ]);
    
        if ($validator->fails()) {
            return response()->json(['message'=>$validator->errors()], 500);
        }

        try 
        {        
            $horaInicio = $request->input('hora_inicio');
            $horaFin = $request->input('hora_fin');

            $query_cruce = Horario::where('turno_id', $request->turno_id)
                            ->where('hora_inicio', '<', $horaFin)
                            ->where('hora_fin', '>', $horaInicio)
                            ->where('estado', 1);

            if($request->servicio_tipo_id != 0) {
                $query_cruce->where('servicio_tipo_id', $request->servicio_tipo_id);
            } else {
                $query_cruce->whereNull('servicio_tipo_id');
            }

            $existeCruce = $query_cruce->exists();

            if ($existeCruce) {
                return response()->json(['message'=>'El horario se cruza con uno existente.'], 500); 
            }      


            $item = new Horario;
            $item->turno_id = $request->turno_id != 0 ? $request->turno_id : null;
            $item->servicio_tipo_id = $request->servicio_tipo_id != 0 ? $request->servicio_tipo_id : null;
            $item->nombre = $request->nombre;
            $item->abreviatura = $request->abreviatura;
            $item->descripcion = $request->descripcion;
            $item->hora_inicio = $request->hora_inicio;
            $item->hora_fin = $request->hora_fin;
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
            'turno_id' => 'required',   
            'servicio_tipo_id' => 'required',            
            'nombre' => 'required',
            'abreviatura' => 'required',  
            'hora_inicio' => 'required|date_format:H:i:s',
            'hora_fin' => 'required|date_format:H:i:s',
            'estado' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['message'=>$validator->errors()], 500);
        }

        try 
        {
            $item = Horario::find($id);   

            if($item)
            {        
                $horaInicio = $request->input('hora_inicio');
                $horaFin = $request->input('hora_fin');

                $query_cruce = Horario::where('turno_id', $item->turno_id)
                            ->where('id', '!=', $item->id)
                            ->where('hora_inicio', '<', $horaFin)
                            ->where('hora_fin', '>', $horaInicio)
                            ->where('estado', 1);

                if($item->servicio_tipo_id != null) {
                    $query_cruce->where('servicio_tipo_id', $item->servicio_tipo_id);
                } else {
                    $query_cruce->whereNull('servicio_tipo_id');
                }

                $existeCruce = $query_cruce->exists();

                if ($existeCruce) {
                    return response()->json(['message'=>'El horario se cruza con uno existente.'], 500); 
                }      

                $item->turno_id = $request->turno_id != 0 ? $request->turno_id : null;
                $item->servicio_tipo_id = $request->servicio_tipo_id != 0 ? $request->servicio_tipo_id : null;
                $item->nombre = $request->nombre;
                $item->abreviatura = $request->abreviatura;
                $item->descripcion = $request->descripcion;
                $item->hora_inicio = $request->hora_inicio;
                $item->hora_fin = $request->hora_fin;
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
        $turno = Horario::find($id);
      
        if($turno == null)
            return response()->json(['message'=>'No se pudo encontrar'], 500);

        /*
        if($rol->users_count > 0)
            return response()->json(['message'=>'El rol tiene usuarios registrados'], 500);

        if($rol->privilegios_count > 0)
            return response()->json(['message'=>'El rol tiene privilegios registrados'], 500);            
        */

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
