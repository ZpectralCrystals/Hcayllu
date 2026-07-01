@extends('layouts.blank')

@section('titulo', 'Mensaje')

@section('contenido')
<div class="container container-tight py-4">
    <div class="text-center mb-4">
      <img src="{{ asset('img/logo_principal.png') }}" height="40" alt="">
    </div>
    <div class="card card-md">        
        <div class="card-body">
            <h2 class="mb-3">                
                {{ isset($datos) ? $datos["titulo"] : "Mensaje" }}
            </h2>
            <p class="text-muted mb-4">
                {!! isset($datos) ? $datos["mensaje"] : "No definido" !!}
            </p>        
            <div class="mt-4">
                @isset($datos)
                    @if($datos["accion"] == "admin")
                    <a href="{{ url('admin') }}" class="btn btn-primary w-100">
                        Ir al inicio
                    </a>
                    @elseif($datos["accion"] == "home")
                    <a href="{{ url('/') }}" class="btn btn-primary w-100">
                        Ir al inicio
                    </a>
                    @elseif($datos["accion"] == "back")
                    <a href="{{ url()->previous() }}" class="btn btn-primary w-100">
                        Regresar
                    </a>
                    @else
                    <a href="javascript:void(0);" onclick="window.close();" class="btn btn-primary w-100">
                        Cerrar
                    </a>
                    @endif
                @else
                <a href="{{ url('/') }}" class="btn btn-primary w-100">
                    Ir al inicio
                </a>
                @endisset
            </div>       
        </div>
    </div>
</div>
@endsection