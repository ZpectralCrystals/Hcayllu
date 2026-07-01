@extends('layouts.admin')
@section('titulo', 'Administración de guardias')

@section('css')
<link href="{{ asset('css/month_picker.css') }}" rel="stylesheet"/>     
<link href="{{ asset('css/calendario.css') }}" rel="stylesheet"/> 
@endsection

@section('js')
<script src="{{ asset('js/month_picker.js?v='.config('app.version')) }}" type="text/javascript"></script>
<script src="{{ asset('js/jc_calendario_v2.js?v='.config('app.version')) }}" type="text/javascript"></script>
<script src="{{ asset('js/administrativo/actividades/guardianias.js?v='.config('app.version')) }}" type="text/javascript"></script>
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
                        <li class="breadcrumb-item">Actividades</li>
                        <li class="breadcrumb-item active" aria-current="page">Guardias</li>
                    </ol>
                </div>
                <h2 class="page-title">
                    Administración de guardias
                </h2>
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
                        <h3 class="card-title">Configuración</h3>
                        <div class="card-actions">
                            @if(count($guardiania_lista) == 0)
                            <button onclick="iniciar_configuracion();" class="btn btn-success">
                                <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-calendar"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 7a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12z" /><path d="M16 3v4" /><path d="M8 3v4" /><path d="M4 11h16" /><path d="M11 15h1" /><path d="M12 15v3" /></svg>
                                Iniciar
                            </button>
                            @endif
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <dl class="col-md-4 col-6 mb-2">
                                <dt>Tipos</dt>
                                <dd>{{ str_pad(config('app.guardianias'), 2, '0', STR_PAD_LEFT) }}</dd>
                            </dl>
                            <dl class="col-md-8 col-6 mb-2">
                                <dt>Intervalo</dt>
                                <dd>{{ str_pad(config('app.intervalos'), 2, '0', STR_PAD_LEFT) }} días</dd>
                            </dl>
                            <dl class="col-md-4 col-6 mb-2">
                                <dt>Laborado</dt>
                                @php
                                    $laborado = 0;
                                    $guardianias = (int)config('app.guardianias');
                                    $intervalos = (int)config('app.intervalos');
                                    $laborado = ($guardianias - 1) * $intervalos;
                                @endphp
                                <dd>{{ str_pad($laborado, 2, '0', STR_PAD_LEFT) }} días</dd>
                            </dl>
                            <dl class="col-md-4 col-6 mb-2">
                                <dt>Descanso</dt>
                                <dd>{{ str_pad(config('app.intervalos'), 2, '0', STR_PAD_LEFT) }} días</dd>
                            </dl>
                            <dl class="col-md-4 mb-2">
                                <dt>Fecha de inicio</dt>
                                @if(count($guardiania_lista) > 0)
                                <dd>{{ $guardiania_lista[0]->fecha_inicio->format('d/m/Y') }}</dd>
                                @else
                                <dd>-</dd>
                                @endif
                            </dl>
                        </div>                      
                        
                    </div>
                </div>                
                <div class="mb-3" style="font-size: 11px; line-height: 11px;">
                    <div class="d-inline-block pe-3 pb-1">
                        <div class="d-flex align-items-center">
                            <span class="box_estado asiste esperado"></span>
                            <span class="ps-1">ASISTE SEGUN INTERVALO</span>
                        </div>  
                    </div>
                    <div class="d-inline-block pe-3 pb-1">
                        <div class="d-flex align-items-center">
                            <span class="box_estado asiste"></span>
                            <span class="ps-1">ASISTE FUERA DE INTERVALO</span>
                        </div>  
                    </div> 
                    <div class="d-inline-block pe-3 pb-1">
                        <div class="d-flex align-items-center">
                            <span class="box_estado esperado"></span>
                            <span class="ps-1">DÍA LIBRE SEGUN INTERVALO</span>
                        </div>  
                    </div>                    
                    <div class="d-inline-block pe-3 pb-1">
                        <div class="d-flex align-items-center">
                            <span class="box_estado"></span>
                            <span class="ps-1">DÍA LIBRE FUERA DE INTERVALO</span>
                        </div>  
                    </div> 
                    
                </div>
            </div>
            <div class="col-md-6">
                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title">Guardias</h3>
                        <div class="card-actions">
                            @if(count($guardiania_lista) > 0)
                            <button onclick="ampliar_configuracion();" class="btn btn-primary">
                                <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-calendar-plus"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12.5 21h-6.5a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v5" /><path d="M16 3v4" /><path d="M8 3v4" /><path d="M4 11h16" /><path d="M16 19h6" /><path d="M19 16v6" /></svg>
                                Ampliar
                            </button>
                            @endif
                        </div>
                    </div>
                    @if(count($guardiania_lista) > 0)
                    <div class="list-group list-group-flush">
                        @foreach ($guardiania_lista as $guardiania_item)
                        <div class="list-group-item">
                            <div class="row align-items-center">
                                <div class="col-auto">                                         
                                    <span class="avatar bg-primary-lt">{{ $guardiania_item->abreviatura }}</span>
                                </div>            
                                <div class="col text-truncate">
                                    <div class="text-reset">{{ $guardiania_item->nombre }}</div>                                    
                                    <div class="d-block text-secondary text-truncate mt-n1">
                                        <ul class="list-inline list-inline-dots mb-0">
                                            <li class="list-inline-item">INICIO: {{ $guardiania_item->fecha_inicio->format('d/m/Y') }}</li>
                                            @if($guardiania_item->ultima_programacion != null)
                                            <li class="list-inline-item text-primary">FIN: {{ $guardiania_item->ultima_programacion->fecha_fin->format('d/m/Y') }}</li>
                                            @else
                                            <li class="list-inline-item">FIN: -</li>
                                            @endif
                                        </ul>                                       
                                    </div>
                                </div>                                  
                                <div class="col-auto">
                                    @if($guardiania_item->ultima_programacion != null)
                                        @if($guardiania_item->ultima_programacion->fecha_fin->lt($ampliarse))
                                        <div class="text-warning" data-bs-toggle="tooltip" data-bs-placement="top" title="Debe ampliarse la programación antes de: {{ $guardiania_item->ultima_programacion->fecha_fin->format('d/m/Y') }}">
                                            <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-alert-hexagon icon-tada"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M19.875 6.27c.7 .398 1.13 1.143 1.125 1.948v7.284c0 .809 -.443 1.555 -1.158 1.948l-6.75 4.27a2.269 2.269 0 0 1 -2.184 0l-6.75 -4.27a2.225 2.225 0 0 1 -1.158 -1.948v-7.285c0 -.809 .443 -1.554 1.158 -1.947l6.75 -3.98a2.33 2.33 0 0 1 2.25 0l6.75 3.98h-.033z" /><path d="M12 8v4" /><path d="M12 16h.01" /></svg>
                                        </div>
                                        @endif
                                    @endif
                                </div>                                
                            </div>
                        </div>
                        @endforeach                        
                    </div>
                    @else
                    <div class="card-body">
                        <div class="alert alert-important" role="alert">
                            No se ha iniciado la configuración de guardias.
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Calendario</div>
                        <div class="card-actions">
                            <input type="hidden" id="mes" value="">                                                                        
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div id="calendario"></div>
                    </div>
                    <div id="cargando_programacion" class="cargando">
                        <div class="text-center pt-4">
                          <div class="spinner-border text-blue" role="status"></div> <b>Cargando...</b>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('modal')
<!-- MODAL INICIAR -->
<div id="iniciar" class="modal modal-blur fade" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Iniciar configuración</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div id="form_iniciar" class="modal-body">  
                <div class="form-group form-required">
                    <label class="form-label">Fecha de inicio</label>
                    <input id="fecha_inicio" type="text" class="form-control validar_fecha" placeholder="dd/mm/yyyy" maxlength="190">
                </div> 
            </div>   
            <div class="modal-footer">                
                <button type="button" class="btn ms-auto" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="guardar_programacion()">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-device-floppy" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                        <path d="M6 4h10l4 4v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2"></path>
                        <path d="M12 14m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"></path>
                        <path d="M14 4l0 4l-6 0l0 -4"></path>
                    </svg>
                    Guardar
                </button>
            </div>       
        </div>
    </div>
</div>

<!-- MODAL REPROGRAMAR -->
<div id="reprogramar" class="modal modal-blur fade" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Reprogramar configuración</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div id="form_reprogramar" class="modal-body">  
                <div class="form-group mb-3">
                    <label class="form-label">Guardia</label>
                    <input id="rep_guardiania" type="text" class="form-control" placeholder="" disabled>
                </div>
                <div class="row">
                    <div class="col-md-3 form-group mb-3">
                        <label class="form-label">Programado</label>
                        <input id="rep_estado" type="text" class="form-control" placeholder="" disabled>
                    </div>
                    <div class="col-md-9 form-group mb-3">
                        <label class="form-label">Descripcion</label>
                        <input id="rep_descripcion" type="text" class="form-control" placeholder="" disabled>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 form-group mb-3">
                        <label class="form-label">Fecha inicio</label>
                        <input id="rep_fecha_inicio" type="text" class="form-control" placeholder="" disabled>
                    </div>
                    <div class="col-md-4 form-group form-required mb-3">
                        <label class="form-label">Fecha fin</label>
                        <input id="rep_fecha_fin" type="text" class="form-control validar_fecha validar_fecha_mayor:rep_fecha_inicio" placeholder="dd/mm/yyyy" maxlength="190">
                    </div>
                    <div class="col-md-4 form-group mb-3">
                        <label class="form-label">Dias</label>
                        <input id="rep_dias" type="text" class="form-control" placeholder="" disabled>
                    </div>
                </div>
                <div class="alert alert-warning mb-0" role="alert">	
                    <div class="d-flex">
                        <div>
                            <!-- Download SVG icon from http://tabler.io/icons/icon/info-circle -->
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon alert-icon icon-2"><path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0"></path><path d="M12 9h.01"></path><path d="M11 12h1v4h1"></path></svg>              
                        </div>
                        <div>
                            Las programaciones posteriores se <b>desplazarán</b> conforme a la nueva programación.
                        </div>
                    </div>                    
                </div>
                <div id="cargando_programar" class="cargando">
                    <div class="text-center pt-4">
                      <div class="spinner-border text-blue" role="status"></div> <b>Cargando...</b>
                    </div>
                </div>
            </div>   
            <div class="modal-footer">                
                <button type="button" class="btn ms-auto" data-bs-dismiss="modal">Cancelar</button>
                <button id="guardar_reprogramacion" type="button" class="btn btn-primary" onclick="guardar_reprogramacion()">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-device-floppy" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                        <path d="M6 4h10l4 4v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2"></path>
                        <path d="M12 14m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"></path>
                        <path d="M14 4l0 4l-6 0l0 -4"></path>
                    </svg>
                    Guardar
                </button>
            </div>       
        </div>
    </div>
</div>


<!-- MODAL AMPLIAR -->
<div id="ampliar" class="modal modal-blur fade" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ampliar programación</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">    
                @if(count($guardiania_lista) > 0)   
                
                @php
                    $ultima_proxima = null;
                    $guardiania = '';
                    foreach ($guardiania_lista as $guardiania_item) {
                        if($guardiania_item->ultima_programacion != null) {
                            if($ultima_proxima != null) {
                                if($guardiania_item->ultima_programacion->fecha_fin->lt($ultima_proxima)) {
                                    $ultima_proxima = $guardiania_item->ultima_programacion->fecha_fin;
                                    $guardiania = $guardiania_item->nombre;
                                }
                            } else {
                                $ultima_proxima = $guardiania_item->ultima_programacion->fecha_fin;
                                $guardiania = $guardiania_item->nombre;
                            }       
                        }                 
                    }
                @endphp
                
                <div class="form-group mb-3">
                    <label class="form-label">Fin de programación más próxima</label>
                    <input type="text" class="form-control" value="{{ $ultima_proxima != null ? $ultima_proxima->format('d/m/Y').' - '.$guardiania : '-' }}" disabled>
                </div>
                <div class="row">                   
                    <div class="col-md-6 form-group mb-3">
                        <label class="form-label">Alertar desde</label>
                        <input type="text" class="form-control" value="HOY + {{ str_pad(config('app.esperado'), 2, '0', STR_PAD_LEFT) }} meses" disabled>
                    </div>
                    <div class="col-md-6 form-group mb-3">
                        <label class="form-label">Plazo de ampliación</label>
                        <input type="text" class="form-control" value="HOY + {{ str_pad(config('app.plazo'), 2, '0', STR_PAD_LEFT) }} meses" disabled>
                    </div>                  
                </div>
                <div class="alert alert-warning mb-0" role="alert">	
                    <div class="d-flex">
                        <div>
                            <!-- Download SVG icon from http://tabler.io/icons/icon/info-circle -->
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon alert-icon icon-2"><path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0"></path><path d="M12 9h.01"></path><path d="M11 12h1v4h1"></path></svg>              
                        </div>
                        <div>
                            Se ampliará la programacion hasta alcanzar el plazo de ampliación
                        </div>
                    </div>                    
                </div>
                @else
                <div class="card-body">
                    <div class="alert alert-important" role="alert">
                        No se ha iniciado la configuración de guardias.
                    </div>
                </div>
                @endif
            </div>   
            <div class="modal-footer">                
                <button type="button" class="btn ms-auto" data-bs-dismiss="modal">Cancelar</button>
                @if(count($guardiania_lista) > 0)
                <button type="button" class="btn btn-success" onclick="iniciar_ampliacion()">
                    <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-calendar-plus"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12.5 21h-6.5a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v5" /><path d="M16 3v4" /><path d="M8 3v4" /><path d="M4 11h16" /><path d="M16 19h6" /><path d="M19 16v6" /></svg>
                    Iniciar
                </button>
                @endif
            </div>       
        </div>
    </div>
</div>
@endsection