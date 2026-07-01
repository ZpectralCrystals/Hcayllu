@extends('layouts.admin')
@section('titulo', 'Detalle de marcación')

@section('js')
<script src="{{ asset('js/administrativo/asistencia/marcaciones_detalle.js?v='.config('app.version')) }}" type="text/javascript"></script>
@endsection
@section('contenido')
<div class="container-xl">
    <!-- Page title -->
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col">
                <div class="mb-0">
                    <ol class="breadcrumb" aria-label="breadcrumbs">
                        <li class="breadcrumb-item"><a href="{{ url('admin') }}">Inicio</a></li>
                        <li class="breadcrumb-item">Asistencia</li>
                        <li class="breadcrumb-item"><a href="{{ url('admin/asistencia/marcaciones') }}">Marcaciones</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Detalle</li>
                    </ol>
                </div>
                <h2 class="page-title">
                    Detalle de marcación
                </h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">        
                    <a href="{{ url('admin/asistencia/marcaciones') }}" class="btn btn-responsivo">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-arrow-left" width="24" height="24" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l14 0" /><path d="M5 12l6 6" /><path d="M5 12l6 -6" /></svg>
	                    <span class="btn-texto">Regresar</span> 
                    </a>                    
                </div>
            </div> 
        </div>
    </div>
</div>
<div class="page-body">
    <div class="container-xl">
        <div class="row row-cards">
            <div class="col-md-6">
                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title">
                            @if($marcacion->empleado->asoc_tipo == 0) 
                            Empleado
                            @else
                            Visitante
                            @endif
                        </h3>                                          
                    </div>
                    <div class="card-body">
                        @if($marcacion->empleado->asoc_tipo == 0)
                        <dl>
                            <dt>Documento de identidad</dt>
                            <dd>{{ $marcacion->empleado->identidad_documento->abreviatura ?? '-'}}: {{ $marcacion->empleado->nro_documento }}</dd>
                            <dt>Nombre</dt>
                            <dd>{{ $marcacion->empleado->nombre }} {{ $marcacion->empleado->apaterno }} {{ $marcacion->empleado->amaterno }}</dd>
                            <dt>Categoría</dt>
                            <dd>{{ $marcacion->empleado->categoria->nombre ?? '-' }}</dd>
                            <dt>Área</dt>
                            <dd>{{ $marcacion->empleado->area->nombre ?? '-' }}</dd>
                            <dt>Cargo</dt>
                            <dd>{{ $marcacion->empleado->cargo ?? '-' }}</dd>
                            <dt>Guardia</dt>
                            <dd>{{ $marcacion->empleado->guardiania->nombre ?? '-' }}</dd>
                            <dt>Turno</dt>
                            <dd>{{ $marcacion->empleado->turno->nombre ?? '-' }}</dd>
                        </dl>
                        @else
                        <dl>                            
                            <dt>Nombre</dt>
                            <dd>{{ $marcacion->empleado->nombre }} {{ $marcacion->empleado->apaterno }} {{ $marcacion->empleado->amaterno }}</dd>                            
                        </dl>
                        @endif
                    </div>
                </div>                
            </div>
            <div class="col-md-6">
                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title">
                            Marcación
                        </h3>
                        <div class="card-actions">
                            @if($marcacion->estado == 1)
                            <span class="badge bg-green-lt">APP</span>
                            @else
                            <span class="badge bg-purple-lt">MANUAL</span>
                            @endif
                        </div>      
                    </div>
                    <div class="card-body">
                        <dl>
                            <dt>Tipo de servicio</dt>
                            @if($marcacion->servicio_tipo_id == null)
                            <dd>ASISTENCIA</dd>
                            @else
                            <dd>{{ $marcacion->servicio_tipo->nombre }}</dd>
                            @endif
                            @if($marcacion->proveedor != null)
                            <dt>Proveedor</dt>
                            <dd>{{ $marcacion->proveedor->razon_social }}</dd>
                            @endif
                            <dt>Sede</dt>
                            <dd>{{ $marcacion->sede->nombre }}</dd>
                            <dt>Fecha</dt>
                            <dd>{{ $marcacion->fecha->format('d/m/Y H:i') }} h</dd>
                            @if($marcacion->valor_referencial != null && $marcacion->valor_referencial != "")
                            <dt>Monto referencial</dt>
                            <dd>{{ $marcacion->valor_referencial }}</dd>
                            @endif
                            @if($marcacion->observaciones != null && $marcacion->observaciones != "")
                            <dt>Observaciones</dt>
                            <dd>{{ $marcacion->observaciones }}</dd>
                            @endif
                            @if($marcacion->imagen_referencial != null && $marcacion->imagen_referencial != "")
                            <dt>Imágen referencial</dt>
                            <dd style="padding-top: 5px;">
                                <img src="{{ asset('archivo/marcaciones/'.$marcacion->id) }}" alt="imagen" class="w-100" >                                
                            </dd>
                            @endif
                            @if($marcacion->horario_id != null)
                            <dt>Horario</dt>
                            <dd>{{ $marcacion->horario->nombre ?? '-' }}</dd>
                            @endif
                            <dt>Usuario registra</dt>
                            <dd>{{ $marcacion->user->nombre ?? '-' }}</dd>
                        </dl>
                    </div>
                </div>                
            </div>
        </div>
    </div>
</div>
@endsection