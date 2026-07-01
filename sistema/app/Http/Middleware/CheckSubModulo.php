<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckSubModulo
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $submodulo): Response
    {
        $user = Auth::user();
        if($user->rol_id != null) {
            $modulos = $user->rol->modulos();
        } else {
            $modulos = array();
        }
        //
        $permitido = false;

        if($user->asoc_tipo == 1 && $submodulo == 'MARCACIONES') {
            $modulos['ASISTENCIA'] = array_values(array_unique(array_merge($modulos['ASISTENCIA'] ?? [], ['MARCACIONES'])));
            $request->merge(['modulos' => $modulos]);
            return $next($request);
        }

        foreach ($modulos as $modulo) {
            if(in_array($submodulo, $modulo)) {//["MODULOS"=>["SUBMODULO1","SUBMODULO2"]]
                $permitido = true;
                break;
            }
        }

        if($permitido) {
            $request->merge(['modulos' => $modulos]);
            return $next($request);
        } else {
            return abort(403);
        }
    }
}
