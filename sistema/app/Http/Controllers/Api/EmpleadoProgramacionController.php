<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Empleado;
use App\Models\Guardiania;
use App\Models\Empleado_programacion;
use App\Models\Guardiania_programacion;
use App\Models\Programacion_empleado_turno;
use Carbon\Carbon;
use Validator;
use Auth;
use DataTables;
use Illuminate\Http\JsonResponse;

class EmpleadoProgramacionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    /**
     * LISTAR EMPLEADOS PARA PROGRAMACION
     */
    public function listar(Request $request)
    {   
        $sede_id = $request->has('sede_id') ? $request->sede_id : 0;
        $proyecto_id = $request->has('proyecto_id') ? $request->proyecto_id : 0;
        $categoria_id = $request->has('categoria_id') ? $request->categoria_id : 0;
        $programacion_estado = $request->has('programacion_estado') ? $request->programacion_estado : 0;
        $guardiania_id = $request->has('guardiania_id') ? $request->guardiania_id : 0;
        
        //0:empresa
        $query = Empleado::with([
            'identidad_documento',
            'departamento',           
            'sede',
            'area',
            'categoria',
            'proyecto',
            'turno',
            'guardiania',
            'ultima_programacion'
        ])->where('asoc_tipo', 0)->where('estado', 1);

        if($sede_id != 0) {
            $query->where('sede_id', $sede_id);
        }

        if($proyecto_id != 0) {
            $query->where('proyecto_id', $proyecto_id);
        }

        if($categoria_id != 0) {
            $query->where('categoria_id', $categoria_id);
        }

        if($guardiania_id != 0) {
            $query->where('guardiania_id', $guardiania_id);
        }

        if($programacion_estado != 0) {
            $esperado = (int)config('app.esperado');//1 mes
            $ampliarse = Carbon::now()->startOfDay()->addMonths($esperado);  

            if($programacion_estado == 1) {//YA PROGRAMADO HASTA AMPLIARSE
                $query->whereHas('programaciones', function ($query) use ($ampliarse) {
                    $query->where('fecha_fin', '>=', $ampliarse);
                });
            } elseif ($programacion_estado == 2) {//NO TIENE PROGRAMACION O ULTIMA PROGRAMACION FECHA FIN ES MENOR A AMPLIARSE
                $query->whereDoesntHave('programaciones', function ($query) use ($ampliarse) {
                    $query->whereDate('fecha_fin', '>=', $ampliarse);
                });              
            }
        }

        return DataTables::of($query)->toJson();
    }

    /**
     * VISUALIZAR PROGRAMACION DE EMPLEADOS
     */
    public function visualizar(Request $request)
    {
        //obtenemos la fecha deseada (Mes y año)
        $ahora = Carbon::now();  
        $mes = $request->has('mes') ? $request->mes : $ahora->format('m');
        $year = $request->has('year') ? $request->year : $ahora->format('Y');  
        //obtenemos los empleados seleccionados (Ids)
        $prog_empleados = $request->has('prog_empleados') ? $request->prog_empleados : [];      

        //Listamos las guardias programadas del mes y año
        $guardianias = Guardiania::with(['programaciones' => function($query) use ($mes, $year){
            $query->with('guardiania_estado')
                ->where(function($query) use ($mes, $year){
                    $query->where(function($query) use ($mes, $year){
                        $query->whereMonth('fecha_inicio', $mes)->whereYear('fecha_inicio', $year);
                    })->orWhere(function ($query) use ($mes, $year) {
                        $query->whereMonth('fecha_fin', $mes)->whereYear('fecha_fin', $year);
                    });
                });
        }])->where('estado', 1)->whereIn('id', [1,2,3])->orderBy('id')->get();//Solo A, B, C

        //
        $startOfMonth = Carbon::create($year, $mes, 1)->startOfDay();
        $endOfMonth = Carbon::create($year, $mes, 1)->endOfMonth()->endOfDay();

        //Listamos la programación de los empleados seleccionados, del mes y año
        $empleados = [];
        for ($i=0; $i < count($prog_empleados); $i++) { 
            $empleado_temp = Empleado::with([
                'guardiania',
                'programaciones' => function ($query) use ($startOfMonth, $endOfMonth) {
                    $query->with(['guardiania_estado','programacion_empleado_turnos.turno'])
                        ->where(function ($query) use ($startOfMonth, $endOfMonth) {
                            $query->where('fecha_inicio', '<=', $endOfMonth)
                                    ->where('fecha_fin', '>=', $startOfMonth);
                        });
                }
            ])->where('asoc_tipo', 0)->where('id', $prog_empleados[$i])->first();

            if($empleado_temp != null) {
                $empleados[] = $empleado_temp;
            }
        }

        return response()->json([
            'guardianias' => $guardianias, 
            'empleados' => $empleados
        ], 200);
    }

    /**
     * NUEVA PROGRAMACION DE EMPLEADO
     */
    public function nuevo(Request $request)
    {
        $user = Auth::user();

        $validator = Validator::make($request->all(), [ 
            'empleado_id' => 'required',
            'asiste' => 'required',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date'
        ]);

        if ($validator->fails()) {
            return response()->json(['message'=>$validator->errors()], 500);
        }

        try 
        {
            //------------------------VALIDAMOS------------------------

            //Obtenemos el empleado a registrar programación
            $empleado = Empleado::where('asoc_tipo', 0)->where('id', $request->empleado_id)->first();

            if($empleado == null) {
                return response()->json(['message'=>'No se pudo encontrar el empleado'], 500);
            }  

            //Validamos que la fecha fin sea mayor que la fecha inicio
            $programacion_fecha_inicio = new Carbon($request->fecha_inicio);
            $programacion_fecha_fin = new Carbon($request->fecha_fin);

            if($programacion_fecha_inicio->greaterThan($programacion_fecha_fin)) {
                return response()->json(['message'=>'Fecha fin debe ser mayor que la fecha inicio'], 500);
            }

            $existeSolapamiento = Empleado_programacion::where('empleado_id', $empleado->id)
                                    ->where(function($query) use ($programacion_fecha_inicio, $programacion_fecha_fin) {
                                        $query->where('fecha_inicio', '<=', $programacion_fecha_fin)
                                            ->where('fecha_fin', '>=', $programacion_fecha_inicio);
                                    })->exists();
            
            if($existeSolapamiento) {
                return response()->json(['message' => 'El rango de fechas se solapa con otro registro existente.'], 500);
            }

            //validamos que el registro anterior a este, asiste sea diferente al actual
            $ultimo_programacion = Empleado_programacion::where('empleado_id', $empleado->id)
                                    ->where('asoc_tipo', 0)
                                    ->where('fecha_fin', '<=', $programacion_fecha_inicio)
                                    ->orderBy('fecha_fin', 'desc')
                                    ->first();

            if($ultimo_programacion != null && $ultimo_programacion->asiste == $request->asiste) {
                return response()->json(['message'=>'El último registro de programación debe tener un estado diferente al actual'], 500);
            }
            
            //valdadamos si es turno D/N
            if($empleado->turno_id == 3 && $request->asiste == 1) {//3:diurno/nocturno y asiste = 1 (trabaja)

                if ($error = $this->validarTurnosConProgramacion($request->all())) {
                    return $error; // Detiene y retorna el mensaje de error si hay uno
                }
                                
                /*
                
                //not null                
                if (
                    ($request->turno_dia_fecha_inicio == null || $request->turno_dia_fecha_fin == null) &&
                    ($request->turno_noche_fecha_inicio == null || $request->turno_noche_fecha_fin == null)
                ) {
                    return response()->json(['message' => 'Debe ingresar al menos las fechas de inicio y fin del turno día o del turno noche'], 500);
                }

                $turno_dia_fecha_inicio = new Carbon($request->turno_dia_fecha_inicio);
                $turno_dia_fecha_fin = new Carbon($request->turno_dia_fecha_fin);
                $turno_noche_fecha_inicio = new Carbon($request->turno_noche_fecha_inicio);
                $turno_noche_fecha_fin = new Carbon($request->turno_noche_fecha_fin);

                //valiamos que las fechas de los turnos esten dentro del rango de la programación                
                if($turno_dia_fecha_inicio->lt($programacion_fecha_inicio) || $turno_dia_fecha_fin->gt($programacion_fecha_fin) || 
                   $turno_noche_fecha_inicio->lt($programacion_fecha_inicio) || $turno_noche_fecha_fin->gt($programacion_fecha_fin)) {
                    return response()->json(['message'=>'Alguno de los turnos está fuera del rango de la programación'], 500);
                }

                //validamos que las fechas de inicio no sean mayores que las de fin de los turnos
                if($turno_dia_fecha_inicio->greaterThan($turno_dia_fecha_fin) || $turno_noche_fecha_inicio->greaterThan($turno_noche_fecha_fin)) {
                    return response()->json(['message'=>'Fecha fin de los turnos debe ser mayor que la fecha inicio'], 500);
                }                

                //validamos que las fechas de los turnos no se solapen
                if ($turno_dia_fecha_inicio->lte($turno_noche_fecha_fin) && $turno_noche_fecha_inicio->lte($turno_dia_fecha_fin)) {
                    return response()->json(['message' => 'Los turnos se solapan entre sí'], 500);
                }

                //Validamos que la suma de los turnos cubre exactamente la programación
                $turno_dia_duracion = $turno_dia_fecha_inicio->diffInDays($turno_dia_fecha_fin) + 1;
                $turno_noche_duracion = $turno_noche_fecha_inicio->diffInDays($turno_noche_fecha_fin) + 1;
                $programacion_duracion = $programacion_fecha_inicio->diffInDays($programacion_fecha_fin) + 1;

                if ($turno_dia_duracion + $turno_noche_duracion !== $programacion_duracion) {
                    return response()->json(['message'=>'La suma de los turnos no cubre completamente los días de la programación'], 500);
                }
                    */
            }
            
            //------------------------------REGISTRAMOS----------------------------------------  

            //Consultamos si existe una programación de guardiania para la fecha
            $esperado = Guardiania_programacion::where('guardiania_id', $empleado->guardiania_id)
                        ->where('asiste', $request->asiste)
                        ->whereDate('fecha_inicio', '=', $request->fecha_inicio)
                        ->whereDate('fecha_fin', '=', $request->fecha_fin)
                        ->first();

            $item = new Empleado_programacion;
            $item->empleado_id = $empleado->id;
            $item->asoc_tipo = 0;//0:empleado de empresa
            //$item->turno_id = $empleado->turno_id;
            $item->guardiania_id = $empleado->guardiania_id;
            $item->guardiania_estado_id = ($request->asiste == 1 ? 1 : 2);//(1:trabajo, 2:dia libre)
            $item->fecha_inicio = $request->fecha_inicio;
            $item->fecha_fin = $request->fecha_fin;
            $item->asiste = $request->asiste;
            $item->esperado = $esperado != null ? 1 : 0;            
            $item->user_id = $user->id;

            if($item->save()) {
                //Si es turno D/N, guardamos los turnos
                if($empleado->turno_id == 3 && $request->asiste == 1) {//3:diurno/nocturno y asiste = 1 (trabaja)
                    // Registrar turno día si existe en el request
                    if (!empty($request->turno_dia_fecha_inicio) && !empty($request->turno_dia_fecha_fin)) {
                        $dia = new Programacion_empleado_turno;
                        $dia->empleado_programacion_id = $item->id;
                        $dia->turno_id = 1; // 1: diurno
                        $dia->fecha_inicio = $request->turno_dia_fecha_inicio;
                        $dia->fecha_fin = $request->turno_dia_fecha_fin;
                        $dia->user_id = $user->id;
                        $dia->save();
                    }

                    // Registrar turno noche si existe en el request
                    if (!empty($request->turno_noche_fecha_inicio) && !empty($request->turno_noche_fecha_fin)) {
                        $noche = new Programacion_empleado_turno;
                        $noche->empleado_programacion_id = $item->id;
                        $noche->turno_id = 2; // 2: nocturno
                        $noche->fecha_inicio = $request->turno_noche_fecha_inicio;
                        $noche->fecha_fin = $request->turno_noche_fecha_fin;
                        $noche->user_id = $user->id;
                        $noche->save();
                    }
                }

                return response()->json(['message'=>'Registrado correctamente'], 200);
            }
            else 
                return response()->json(['message'=>'No se pudo registrar'], 500);                  

        }
        catch (\Exception $e) {
            return response()->json(['message'=>$e->getMessage()], 500);
        }
    }

    /**
     * OBTENER PROGRAMACION DE EMPLEADO
     */
    public function obtener(Request $request, $id)
    {
        $programacion = Empleado_programacion::with(['empleado.turno','guardiania','guardiania_estado','programacion_empleado_turnos'])->find($id);
        return response()->json($programacion, 200);
    }

    /**
     * REPROGRAMAR PROGRAMACION DE EMPLEADO (SOLO AMPLIA O REDUCE LA FECHA FIN)
     */
    public function reprogramar(Request $request, $id)
    {
        $user = Auth::user();

        $validator = Validator::make($request->all(), [ 
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date',
        ]);

        if ($validator->fails()) {
            return response()->json(['message'=>$validator->errors()], 500);
        }

        try 
        {
            //Obtenemos la programacion del empleado
            $item = Empleado_programacion::with('guardiania')->where('asoc_tipo', 0)->find($id);   

            if($item)
            {     
                //Obtenemos el empleado a registrar programación
                $empleado = Empleado::where('asoc_tipo', 0)->where('id', $item->empleado_id)->first();

                //------------------------VALIDAMOS------------------------

                if($empleado == null) {
                    return response()->json(['message'=>'No se pudo encontrar el empleado'], 500);
                }  

                //Validamos que la fecha fin sea mayor que la fecha inicio
                $programacion_fecha_inicio = new Carbon($request->fecha_inicio);
                $programacion_fecha_fin = new Carbon($request->fecha_fin);

                if($programacion_fecha_inicio->greaterThan($programacion_fecha_fin)) {
                    return response()->json(['message'=>'Fecha fin debe ser mayor que la fecha inicio'], 500);
                }

                //validamos que no exista solapamiento con otra programación del empleado
                $existeSolapamiento = Empleado_programacion::where('empleado_id', $empleado->id)
                                    ->where('id', '!=', $item->id)
                                    ->where(function($query) use ($programacion_fecha_inicio, $programacion_fecha_fin) {
                                        $query->where('fecha_inicio', '<=', $programacion_fecha_fin)
                                            ->where('fecha_fin', '>=', $programacion_fecha_inicio);
                                    })->exists();

                if($existeSolapamiento) {
                    return response()->json(['message' => 'El rango de fechas se solapa con otro registro existente.'], 500);
                }

                /*
                //validamos que el registro anterior a este, asiste sea diferente al actual
                $ultimo_programacion = Empleado_programacion::where('empleado_id', $empleado->id)
                                        ->where('id', '!=', $item->id)
                                        ->where('asoc_tipo', 0)
                                        ->where('fecha_fin', '<=', $programacion_fecha_inicio)
                                        ->orderBy('fecha_fin', 'desc')
                                        ->first();

                if($ultimo_programacion != null && $ultimo_programacion->asiste == $item->asiste) {
                    return response()->json(['message'=>'El último registro de programación debe tener un estado diferente al actual'], 500);
                }
                */

                //valdadamos si es turno D/N
                if($empleado->turno_id == 3 && $request->asiste == 1) {//3:diurno/nocturno y asiste = 1 (trabaja)

                    if ($error = $this->validarTurnosConProgramacion($request->all())) {
                        return $error; // Detiene y retorna el mensaje de error si hay uno
                    }
                    
                    /*
                    
                    //not null                
                    if($request->turno_dia_fecha_inicio == null || $request->turno_dia_fecha_fin == null || $request->turno_noche_fecha_inicio == null || $request->turno_noche_fecha_fin == null) {
                        return response()->json(['message'=>'Debe ingresar las fechas de inicio y fin del turno dia y noche'], 500);
                    }

                    $turno_dia_fecha_inicio = new Carbon($request->turno_dia_fecha_inicio);
                    $turno_dia_fecha_fin = new Carbon($request->turno_dia_fecha_fin);
                    $turno_noche_fecha_inicio = new Carbon($request->turno_noche_fecha_inicio);
                    $turno_noche_fecha_fin = new Carbon($request->turno_noche_fecha_fin);

                    //valiamos que las fechas de los turnos esten dentro del rango de la programación                
                    if($turno_dia_fecha_inicio->lt($programacion_fecha_inicio) || $turno_dia_fecha_fin->gt($programacion_fecha_fin) || 
                    $turno_noche_fecha_inicio->lt($programacion_fecha_inicio) || $turno_noche_fecha_fin->gt($programacion_fecha_fin)) {
                        return response()->json(['message'=>'Alguno de los turnos está fuera del rango de la programación'], 500);
                    }

                    //validamos que las fechas de inicio no sean mayores que las de fin de los turnos
                    if($turno_dia_fecha_inicio->greaterThan($turno_dia_fecha_fin) || $turno_noche_fecha_inicio->greaterThan($turno_noche_fecha_fin)) {
                        return response()->json(['message'=>'Fecha fin de los turnos debe ser mayor que la fecha inicio'], 500);
                    }                

                    //validamos que las fechas de los turnos no se solapen
                    if ($turno_dia_fecha_inicio->lte($turno_noche_fecha_fin) && $turno_noche_fecha_inicio->lte($turno_dia_fecha_fin)) {
                        return response()->json(['message' => 'Los turnos se solapan entre sí'], 500);
                    }

                    //Validamos que la suma de los turnos cubre exactamente la programación
                    $turno_dia_duracion = $turno_dia_fecha_inicio->diffInDays($turno_dia_fecha_fin) + 1;
                    $turno_noche_duracion = $turno_noche_fecha_inicio->diffInDays($turno_noche_fecha_fin) + 1;
                    $programacion_duracion = $programacion_fecha_inicio->diffInDays($programacion_fecha_fin) + 1;

                    if ($turno_dia_duracion + $turno_noche_duracion !== $programacion_duracion) {
                        return response()->json(['message'=>'La suma de los turnos no cubre completamente los días de la programación'], 500);
                    }

                    */
                }

                //Consultamos si existe una programación de guardiania para la fecha
                $esperado = Guardiania_programacion::where('guardiania_id', $item->guardiania_id)
                        ->where('asiste', $item->asiste)
                        ->whereDate('fecha_inicio', '=', $request->fecha_inicio)
                        ->whereDate('fecha_fin', '=', $request->fecha_fin)
                        ->first(); 

                //Calculamos la diferencia de días
                //$diferencia = $item->fecha_fin->diffInDays($nuevo_fecha_fin);
                //$operacion = $nuevo_fecha_fin->gt($item->fecha_fin) ? 'sumar' : 'restar';
                //Actualizamos los datos
                $item->fecha_inicio = $request->fecha_inicio;
                $item->fecha_fin = $request->fecha_fin;
                $item->esperado = $esperado != null ? 1 : 0;
                $item->user_id = $user->id;

                if($item->save()){
                    //eliminamos los turnos anteriores
                    Programacion_empleado_turno::where('empleado_programacion_id', $item->id)->delete();

                    //Si es turno D/N, guardamos los turnos
                    if($empleado->turno_id == 3 && $request->asiste == 1) {//3:diurno/nocturno y asiste = 1 (trabaja)
                        // Registrar turno día si existe en el request
                        if (!empty($request->turno_dia_fecha_inicio) && !empty($request->turno_dia_fecha_fin)) {
                            $dia = new Programacion_empleado_turno;
                            $dia->empleado_programacion_id = $item->id;
                            $dia->turno_id = 1; // 1: diurno
                            $dia->fecha_inicio = $request->turno_dia_fecha_inicio;
                            $dia->fecha_fin = $request->turno_dia_fecha_fin;
                            $dia->user_id = $user->id;
                            $dia->save();
                        }

                        // Registrar turno noche si existe en el request
                        if (!empty($request->turno_noche_fecha_inicio) && !empty($request->turno_noche_fecha_fin)) {
                            $noche = new Programacion_empleado_turno;
                            $noche->empleado_programacion_id = $item->id;
                            $noche->turno_id = 2; // 2: nocturno
                            $noche->fecha_inicio = $request->turno_noche_fecha_inicio;
                            $noche->fecha_fin = $request->turno_noche_fecha_fin;
                            $noche->user_id = $user->id;
                            $noche->save();
                        }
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

    /**
     * ELIMINAR PROGRAMACION DE EMPLEADO
     */
    public function eliminar(Request $request, $id) 
    {
        $item = Empleado_programacion::withCount('marcaciones')->with('guardiania')->find($id);   

        if($item == null)
            return response()->json(['message'=>'No se pudo encontrar'], 500);

        //$posteriores_count = Empleado_programacion::where('empleado_id', $item->empleado_id)->where('fecha_inicio', '>', $item->fecha_inicio)->count();
        //if($posteriores_count > 0)
            //return response()->json(['message'=>'Solo se puede eliminar la última programación'], 500);

        //$ahora = Carbon::now();  
        //if($ahora->gt($item->fecha_fin)) {
        //    return response()->json(['message'=>'Se ha pasado la fecha máxima para poder eliminar las actividades (HOY).'], 500);
        //} 
    
        //if($item->marcaciones_count > 0)
        //    return response()->json(['message'=>'La programacion ya presenta marcaciones'], 500);
     
        try 
        {
            Programacion_empleado_turno::where('empleado_programacion_id', $item->id)->delete();

            if($item->delete())
                return response()->json(['message'=>'Eliminado correctamente'], 200);
            else 
                return response()->json(['message'=>'No se pudo eliminar'], 500); 
        }
        catch (\Exception $e) {
            return response()->json(['message'=>$e->getMessage()], 500);
        }        
    }

    public function ultimas(Request $request, $id) {
        $programaciones = Empleado_programacion::where('empleado_id', $id)->where('asiste', 1)->orderBy('fecha_fin', 'desc')->take(10)->get();        
        return response()->json($programaciones, 200);
    }


    function validarTurnosConProgramacion(array $request): ?JsonResponse
    {
        // Paso 1: Parsear fechas de programación
        $programacion_fecha_inicio = new Carbon($request['fecha_inicio']);
        $programacion_fecha_fin = new Carbon($request['fecha_fin']);
        $programacion_duracion = $programacion_fecha_inicio->diffInDays($programacion_fecha_fin) + 1;

        // Paso 2: Verificar existencia de turnos completos
        $turnoDiaCompleto = !empty($request['turno_dia_fecha_inicio']) && !empty($request['turno_dia_fecha_fin']);
        $turnoNocheCompleto = !empty($request['turno_noche_fecha_inicio']) && !empty($request['turno_noche_fecha_fin']);

        if (!$turnoDiaCompleto && !$turnoNocheCompleto) {
            return response()->json(['message' => 'Debe registrar al menos un turno (día o noche) con fecha de inicio y fin completas'], 500);
        }

        // Paso 3: Validar que si uno del par existe, el otro también
        if (
            (!empty($request['turno_dia_fecha_inicio']) && empty($request['turno_dia_fecha_fin'])) ||
            (empty($request['turno_dia_fecha_inicio']) && !empty($request['turno_dia_fecha_fin'])) ||
            (!empty($request['turno_noche_fecha_inicio']) && empty($request['turno_noche_fecha_fin'])) ||
            (empty($request['turno_noche_fecha_inicio']) && !empty($request['turno_noche_fecha_fin']))
        ) {
            return response()->json(['message' => 'Debe completar ambos campos de fecha de inicio y fin para cada turno'], 500);
        }

        // Paso 4: Parseo seguro de fechas y validaciones individuales
        if ($turnoDiaCompleto) {
            $turno_dia_fecha_inicio = new Carbon($request['turno_dia_fecha_inicio']);
            $turno_dia_fecha_fin = new Carbon($request['turno_dia_fecha_fin']);

            if ($turno_dia_fecha_inicio->gt($turno_dia_fecha_fin)) {
                return response()->json(['message' => 'La fecha fin del turno día debe ser mayor o igual a la fecha inicio'], 500);
            }

            if ($turno_dia_fecha_inicio->lt($programacion_fecha_inicio) || $turno_dia_fecha_fin->gt($programacion_fecha_fin)) {
                return response()->json(['message' => 'El turno día debe estar dentro del rango de programación'], 500);
            }
        }

        if ($turnoNocheCompleto) {
            $turno_noche_fecha_inicio = new Carbon($request['turno_noche_fecha_inicio']);
            $turno_noche_fecha_fin = new Carbon($request['turno_noche_fecha_fin']);

            if ($turno_noche_fecha_inicio->gt($turno_noche_fecha_fin)) {
                return response()->json(['message' => 'La fecha fin del turno noche debe ser mayor o igual a la fecha inicio'], 500);
            }

            if ($turno_noche_fecha_inicio->lt($programacion_fecha_inicio) || $turno_noche_fecha_fin->gt($programacion_fecha_fin)) {
                return response()->json(['message' => 'El turno noche debe estar dentro del rango de programación'], 500);
            }
        }

        // Paso 5: Validar solapamiento entre turnos
        if ($turnoDiaCompleto && $turnoNocheCompleto) {
            if (
                $turno_dia_fecha_inicio->lte($turno_noche_fecha_fin) &&
                $turno_noche_fecha_inicio->lte($turno_dia_fecha_fin)
            ) {
                return response()->json(['message' => 'Los turnos se solapan entre sí'], 500);
            }
        }

        // Paso 6: Validar que cubren exactamente la programación sin huecos ni solapamientos
        $fechas_cubiertas = collect();

        if ($turnoDiaCompleto) {
            for ($date = $turno_dia_fecha_inicio->copy(); $date->lte($turno_dia_fecha_fin); $date->addDay()) {
                $fechas_cubiertas->push($date->format('Y-m-d'));
            }
        }

        if ($turnoNocheCompleto) {
            for ($date = $turno_noche_fecha_inicio->copy(); $date->lte($turno_noche_fecha_fin); $date->addDay()) {
                $fechas_cubiertas->push($date->format('Y-m-d'));
            }
        }

        $fechas_cubiertas = $fechas_cubiertas->unique()->sort()->values();

        $fechas_programacion = collect();
        for ($date = $programacion_fecha_inicio->copy(); $date->lte($programacion_fecha_fin); $date->addDay()) {
            $fechas_programacion->push($date->format('Y-m-d'));
        }

        if ($fechas_cubiertas->all() !== $fechas_programacion->values()->all()) {
            return response()->json(['message' => 'Las fechas de los turnos no cubren completamente y sin huecos la programación'], 500);
        }

        return null; // validación exitosa
    }

}
