<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Guardiania;
use App\Models\Guardiania_programacion;
use Carbon\Carbon;
use Validator;

class GuardianiaProgramacionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
   
    public function listar(Request $request)
    {       
        $ahora = Carbon::now();  
        $mes = $request->has('mes') ? $request->mes : $ahora->format('m');
        $year = $request->has('year') ? $request->year : $ahora->format('Y');

        $programacion = Guardiania::with(['programaciones' => function($query) use ($mes, $year){
            $query->with('guardiania_estado')
                ->where(function($query) use ($mes, $year){
                    $query->where(function($query) use ($mes, $year){
                        $query->whereMonth('fecha_inicio', $mes)->whereYear('fecha_inicio', $year);
                    })->orWhere(function ($query) use ($mes, $year) {
                        $query->whereMonth('fecha_fin', $mes)->whereYear('fecha_fin', $year);
                    });
                });
        }])->whereIn('id', [1,2,3])->where('estado', 1)->orderBy('id')->get();//Solo A, B, C

        return response()->json($programacion, 200);
    }

    public function obtener(Request $request, $id)
    {
        $programacion = Guardiania_programacion::with(['guardiania','guardiania_estado'])->find($id);
        return response()->json($programacion, 200);
    }

    public function reprogramar(Request $request, $id)
    {
        $user = Auth::user();

        $validator = Validator::make($request->all(), [ 
            'fecha_fin' => 'required|date',
        ]);

        if ($validator->fails()) {
            return response()->json(['message'=>$validator->errors()], 500);
        }

        try 
        {
            $item = Guardiania_programacion::with('guardiania')->find($id);   

            if($item)
            {
                $nueva_fecha_fin = new Carbon($request->fecha_fin);

                $ahora = Carbon::now();  
                if($ahora->gt($item->fecha_fin) || $ahora->gt($item->nueva_fecha_fin)) {
                    return response()->json(['message'=>'Se ha pasado la fecha máxima para poder reprogramar la guardia (HOY).'], 500);
                }
                
                $diferencia = $item->fecha_fin->diffInDays($nueva_fecha_fin);
                $operacion = $nueva_fecha_fin->gt($item->fecha_fin) ? 'sumar' : 'restar';                 
                $item->fecha_fin = $request->fecha_fin;
                $item->esperado = Guardiania_programacion::esperado($item->guardiania->fecha_inicio, $item->fecha_inicio, $request->fecha_fin, $item->asiste);
                $item->user_id = $user->id;

                if($item->save()){
                    //Actualizar posteriores
                    $posteriores = Guardiania_programacion::where('guardiania_id', $item->guardiania_id)->where('fecha_inicio', '>', $item->fecha_inicio)->get();
                    foreach ($posteriores as $posterior) {
                        if($operacion == 'sumar'){
                            $posterior->fecha_inicio = $posterior->fecha_inicio->addDays($diferencia);
                            $posterior->fecha_fin = $posterior->fecha_fin->addDays($diferencia);
                            $posterior->esperado = Guardiania_programacion::esperado($item->guardiania->fecha_inicio, $posterior->fecha_inicio, $posterior->fecha_fin, $posterior->asiste);
                        }
                        else {
                            $posterior->fecha_inicio = $posterior->fecha_inicio->subDays($diferencia);
                            $posterior->fecha_fin = $posterior->fecha_fin->subDays($diferencia);
                            $posterior->esperado = Guardiania_programacion::esperado($item->guardiania->fecha_inicio, $posterior->fecha_inicio, $posterior->fecha_fin, $posterior->asiste);
                        }
                        
                        $posterior->user_id = $user->id;
                        $posterior->save();
                    }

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
}
