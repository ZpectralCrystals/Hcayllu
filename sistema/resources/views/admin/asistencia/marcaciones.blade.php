@extends('layouts.admin')
@section('titulo', 'Consulta de marcaciones')

@section('css')
<link href="{{ asset('lib/select2/css/select2.min.css') }}" rel="stylesheet">
<link href="{{ asset('lib/select2/css/select2-bootstrap4.min.css') }}" rel="stylesheet">
<link href="{{ asset('css/select2fix.css?v='.config('app.version')) }}" rel="stylesheet">
<link href="{{ asset('lib/vanillajs-datepicker-1.3.4/dist/css/datepicker-bs5.css') }}" rel="stylesheet">
@endsection

@section('js')
<script src="{{ asset('lib/datatables/datatables.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('lib/select2/js/select2.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('lib/select2/js/i18n/es.js') }}" type="text/javascript"></script>
<script src="{{ asset('lib/vanillajs-datepicker-1.3.4/dist/js/datepicker-full.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('lib/vanillajs-datepicker-1.3.4/dist/js/locales/es.js') }}" type="text/javascript"></script>
<script>
    const proveedores = {!! $proveedores !!};
    const sedes = {!! $sedes !!};
    const horarios = {!! $horarios !!};
    const proveedorBloqueadoId = {{ $proveedor_bloqueado_id ?? 0 }};
    const soloLectura = {{ $solo_lectura ? 'true' : 'false' }};
</script>
<script src="{{ asset('js/administrativo/asistencia/marcaciones.js?v='.config('app.version')) }}" type="text/javascript"></script>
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
                        <li class="breadcrumb-item active" aria-current="page">Marcaciones</li>
                    </ol>
                </div>
                <h2 class="page-title">
                    Consulta de marcaciones
                </h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">                   
                    @if(!$solo_lectura)
                    <button onclick="nuevo();"  class="btn btn-warning btn-responsivo">
	                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="12" y1="5" x2="12" y2="19" /><line x1="5" y1="12" x2="19" y2="12" /></svg>
                        <span class="btn-texto">Agregar manual</span> 
                    </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
<div class="page-body">
    <div class="container-xl">
        <div class="row row-cards">
            <div class="col-12">
                <div class="card">
                    <div class="card-header pb-2 bg_header">
                        <div class="w-100">
                            <div class="row" id="form_editar"> 
                                <div class="col-md-4 select_label_container mb-2">
                                    <div class="select_label_min">PROVEEDOR</div>
                                    <select id="proveedor_select" class="form-select" title="PROVEEDOR"></select>
                                </div>
                                <div class="col-md-3 select_label_container mb-2">
                                    <div class="select_label_min">SERVICIOS</div>
                                    <select id="servicio_tipo_select" class="form-select">
                                        <option value="-1">SERVICIOS - [TODOS]</option>
                                        <option value="0">ASISTENCIA</option>
                                        @foreach ($servicio_tipos as $servicio)
                                        <option value="{{ $servicio->id }}">{{ $servicio->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3 select_label_container mb-2">
                                    <div class="select_label_min">PERIODO</div>                                  
                                    <div id="rango_fecha_select" class="input-group">
                                        <input id="fecha_inicio_select" type="text" name="start" class="form-control" value="{{ $ahora->copy()->startOfMonth()->format('d/m/Y')}}">
                                        <span class="input-group-text">a</span>
                                        <input id="fecha_final_select" type="text" name="end" class="form-control" value="{{ $ahora->format('d/m/Y')}}">  
                                    </div> 
                                </div> 
                                <div class="col-md-2 select_label_container form-group mb-2 text-end">
                                    <button onclick="descargar();" class="btn btn-teal">
                                        <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-table-down"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12.5 21h-7.5a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v7.5" /><path d="M3 10h18" /><path d="M10 3v18" /><path d="M19 16v6" /><path d="M22 19l-3 3l-3 -3" /></svg>
                                        Descargar
                                    </button> 
                                </div>                                      
                            </div>
                        </div>
                    </div>
                    <div id="t_principal">
                        <table id="t_marcaciones" class="table card-table table-vcenter text-nowrap datatable" width="100%">
                            <thead>
                                <tr>
                                    <th>DOCUMENTO</th>
                                    <th>EMPLEADO</th>
                                    <th></th>
                                    <th></th>
                                    <th>SERVICIO</th>
                                    <th>SEDE</th>
                                    <th>FECHA</th>
                                    <th>OBSERVACIONES</th>                                                                                                
                                    <th>DETALLES</th>     
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="9">Cargando...</td>
                                </tr>
                            </tbody>
                        </table>   
                    </div>                    
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


@section('modal')
<!-- MODAL MODIFICAR -->
<div id="editar" class="modal modal-blur fade" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="titulo_editar" class="modal-title">Nuevo registro manual</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div id="form_editar" class="modal-body pb-1"> 
                <div class="form-group mb-3 form-required">
                    <label class="form-label">Empleado</label>
                    <select id="empleado_id" class="form-select validar_select">
                        <option value="0">Seleccione...</option>
                    </select>
                </div>
                <div class="row">
                    <div class="col-md-6 form-group mb-3 form-required">
                        <label class="form-label">Servicio</label>
                        <select id="servicio_tipo_id" class="form-select validar_select_1">
                            <option value="-1">Seleccione...</option>
                            <option value="0">ASISTENCIA</option>
                            @foreach ($servicio_tipos as $servicio)
                            <option value="{{ $servicio->id }}">{{ $servicio->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 form-group mb-3">
                        <label class="form-label">Horario</label>
                        <select id="horario_id" class="form-select">
                            <option value="0">Seleccione...</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group mb-3">
                    <label class="form-label">Proveedor</label>
                    <select id="proveedor_id" class="form-select">
                        <option value="0">Seleccione...</option>                       
                    </select>
                </div>
                <div class="form-group mb-3 form-required">
                    <label class="form-label">Sede</label>
                    <select id="sede_id" class="form-select validar_select">
                        <option value="0">Seleccione...</option>                       
                    </select>
                </div>
                <div class="row">
                    <div class="col-md-6 form-group mb-3 form-required">
                        <label class="form-label">Fecha</label>
                        <input id="fecha_registro" type="text" class="form-control" placeholder="dd/mm/yyyy" autocomplete="off">
                    </div>
                    <div class="col-md-3 form-group mb-3 form-required">
                        <label class="form-label">Hora</label>
                        <input id="hora" type="text" class="form-control validar_hora" placeholder="HH:mm" maxlength="5">
                    </div>
                    <div class="col-md-3 form-group mb-3">
                        <label class="form-label">Valor</label>
                        <input id="valor_referencial" type="text" class="form-control validar_decimal" autocomplete="off">
                    </div>
                </div>
                <div class="form-group mb-3">
                    <label class="form-label">Observaciones</label>
                    <textarea id="observaciones" class="form-control mayuscula"></textarea>
                </div>        
            </div>   
            <div class="modal-footer">
                <div>
                    
                </div>
                <button type="button" class="btn ms-auto" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="guardar()">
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
@endsection
