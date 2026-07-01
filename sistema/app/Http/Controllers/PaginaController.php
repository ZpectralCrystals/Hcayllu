<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Mail\ContactoMail;
use Mail;

class PaginaController extends Controller
{
    public function index(Request $request)
    {
        return view('pagina.index');
    }
    public function nosotros(Request $request)
    {
        return view('pagina.nosotros');
    }
    public function politicas(Request $request)
    {
        return view('pagina.politicas');
    }
    public function servicios(Request $request)
    {
        return view('pagina.servicios');
    }
    public function contacto(Request $request)
    {
        return view('pagina.contacto');
    }
    public function sendMail(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string',
            'correo' => 'required|email',
            'mensaje' => 'required|string',
        ]);

        $data = [
            'nombre' => $request->nombre,
            'correo' => $request->correo,
            'mensaje' => $request->mensaje,
        ];
        $correo = config('app.web_email');

        //Mail::to('destinatario@gmail.com')->send(new ContactoMail($data));
        Mail::send('pagina.email', ['data' => $data], function ($message) use ($correo) {
            $message
                ->to($correo)
                ->subject('Desde la pagina de contacto');
        });
        return response()->json(['message' => 'Correo enviado correctamente']);
    }
}
