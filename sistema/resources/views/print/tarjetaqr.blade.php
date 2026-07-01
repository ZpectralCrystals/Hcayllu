@extends('layouts.print')

@section('contenido')
<style>
    .tarjeta{
        display: inline-block; 
        width: 5.4cm; 
        height: 8.6cm; 
        border: 1px dashed #d1d1d1;        
        padding: 10px;
        box-sizing: border-box;
    }

    .tarjeta_container {
        position: relative;
        height: 100%;
        width: 100%;
    }

    .super {
        background: #3E4095;
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 140px;
        border-radius: 5px 5px 0 0;
    }

    .datos {
        z-index: 2;
        position: relative;
        padding: 20px 10px;
    }

    .logo {
        margin-bottom: 10px;
    }

    .qr {
        background: #fff;
        padding: 12px;
        display: inline-block;
        border-radius: 3px;
    }

    .nombre {
        font-size: 14px;
        color: #3e4095;
        font-weight: bold;
        line-height: 1.1;
        padding: 0;
    }

    .categoria {
        color: #3e4095;
        font-size: 12px;
        line-height: 1;
    }

    .separador {
        width: 150px;
        display: inline-block;
        height: 2px;
        background: #3e4095a3;
    }

    .detalle {
        color: #3f3f3f;
        font-size: 10px;
        line-height: 1;
    }

    .base {
        background: #FC0004;
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 10px;
        border-radius: 0 0 5px 5px;
    }
</style>
    @foreach ($listado as $empleado)
    <div class="tarjeta">    
        <div class="tarjeta_container">
            <div class="super"></div>
            <div class="datos">
                <table>
                    <tbody>
                        <tr><td class="text-center"><img class="logo" src="{{ asset('img/logo_principal_white.png') }}" height="32"></td></tr>
                        <tr><td class="text-center"><div class="qr">{!! QrCode::size(100)->generate($empleado->codigo) !!}</div></td></tr>
                        @if($empleado->asoc_tipo == 0)
                        <tr><td class="text-center nombre">{{ $empleado->nombre.' '.$empleado->apaterno.' '.$empleado->amaterno }}</td></tr>
                        <tr><td class="text-center categoria">{{ $empleado->categoria != null ? $empleado->categoria->nombre : '-' }}</td></tr>
                        <tr><td class="text-center"><div class="separador"></div></td></tr>
                        <tr><td class="text-center detalle">{{ $empleado->identidad_documento->abreviatura.': '.$empleado->nro_documento }}<br>{{ $empleado->cargo }}</td></tr>            
                        @elseif($empleado->asoc_tipo == 2)
                        <tr><td class="text-center nombre" style="font-size: 20px;">VISITANTE</td></tr>
                        <tr><td class="text-center categoria">{{ $empleado->nombre }}</td></tr>
                        <tr><td class="text-center"><div class="separador"></div></td></tr>
                        <tr><td class="text-center text-muted"><p>Por favor retornar la tarjeta luego del periodo de uso</p></td></tr>
                        @endif
                    </tbody>
                </table>  
            </div>
            <div class="base"></div>
        </div>      
    </div>  
    @endforeach    
@endsection