<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Marcacion;

class ArchivoController extends Controller
{
    public function marcaciones_imagen(Request $request, $id)
    {     
        $marcacion = Marcacion::where('id', $id)->first();
        
        if($marcacion == null)
            return view('mensaje', ['datos' => array('titulo' => "Error", 'mensaje' => "No se encontro el archivo.", 'accion' => "close" )]);

        $ruta = Storage::disk("local")->path($marcacion->imagen_referencial);

        if(!file_exists($ruta))
            return view('mensaje', ['datos' => array('titulo' => "Error", 'mensaje' => "No se encontro el archivo.", 'accion' => "close" )]);

        return response()->file($ruta);   
    }
}
