@extends('layouts.admin')
@section('titulo', 'Empleados')

@section('js')
<script src="{{ asset('lib/datatables/datatables.min.js') }}" type="text/javascript"></script>
<script>
    const provincias = {!! $provincias !!};
    const distritos = {!! $distritos !!};
</script>
<script src="{{ asset('js/administrativo/mantenimiento/empresa_empleados.js?v='.config('app.version')) }}" type="text/javascript"></script>
@endsection
@section('contenido')
<div class="container-fluid">
    <!-- Page title -->
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col">
                <div class="mb-0">
                    <ol class="breadcrumb" aria-label="breadcrumbs">
                        <li class="breadcrumb-item"><a href="{{ url('admin') }}">Inicio</a></li>
                        <li class="breadcrumb-item">Mantenimiento</li>
                        <li class="breadcrumb-item active" aria-current="page">Empleados</li>
                    </ol>
                </div>
                <h2 class="page-title">
                    Empleados
                </h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">                   
                    <button onclick="nuevo();"  class="btn btn-primary btn-responsivo">
	                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="12" y1="5" x2="12" y2="19" /><line x1="5" y1="12" x2="19" y2="12" /></svg>
                        <span class="btn-texto">Agregar</span> 
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="page-body">
    <div class="container-fluid">
        <div class="row row-cards">
            <div class="col-12">
                <div class="card">
                    <div class="card-header pb-2 bg_header">
                        <div class="w-100">
                            <div class="row"> 
                                <div class="col-md-3 select_label_container mb-2">
                                    <div class="select_label_min">PROYECTO</div>
                                    <select id="proyecto_select" class="form-select">
                                        <option value="0">PROYECTO - TODOS</option>
                                        @foreach ($proyectos as $proyecto)
                                        <option value="{{ $proyecto->id }}">{{ $proyecto->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3 select_label_container mb-2">
                                    <div class="select_label_min">GUARDIA</div>
                                    <select id="guardiania_select" class="form-select">
                                        <option value="0">GUARDIA - TODOS</option>
                                        @foreach ($guardianias as $guardiania)
                                        <option value="{{ $guardiania->id }}">{{ $guardiania->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3 select_label_container mb-2">
                                    <div class="select_label_min">CATEGORÍA</div>
                                    <select id="categoria_select" class="form-select">
                                        <option value="0">CATEGORÍA - TODOS</option>
                                        @foreach ($categorias as $categoria)
                                        <option value="{{ $categoria->id }}">{{ $categoria->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>  
                                <div class="col-md col-12 select_label_container mb-2">
                                    <div class="select_label_min">TURNO</div>
                                    <select id="turno_select" class="form-select">
                                        <option value="0">TURNO - TODOS</option>
                                        @foreach ($turnos as $turno)
                                        <option value="{{ $turno->id }}">{{ $turno->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-auto col-12">
                                    <button class="btn" onclick="imprimir_qr_general();">
                                        <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-printer"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M17 17h2a2 2 0 0 0 2 -2v-4a2 2 0 0 0 -2 -2h-14a2 2 0 0 0 -2 2v4a2 2 0 0 0 2 2h2" /><path d="M17 9v-4a2 2 0 0 0 -2 -2h-6a2 2 0 0 0 -2 2v4" /><path d="M7 13m0 2a2 2 0 0 1 2 -2h6a2 2 0 0 1 2 2v4a2 2 0 0 1 -2 2h-6a2 2 0 0 1 -2 -2z" /></svg>
                                        Imprimir QR
                                    </button>
                                </div>                
                            </div>
                            <div class="">
                                <div id="empleados_print_list" class="tags-list">

                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="t_principal">
                        <table id="t_empleados" class="table card-table table-vcenter text-nowrap datatable" width="100%">
                            <thead>
                                <tr>
                                    <th>DOCUMENTO</th>
                                    <th>NOMBRE</th>
                                    <th>A. PATERNO</th>
                                    <th>A. MATERNO</th>
                                    <th>CARGO</th>
                                    <th>PROYECTO</th>
                                    <th>GUARDIA</th>
                                    <th>QR</th>
                                    <th>ESTADO</th>
                                    <th>ACCIONES</th>     
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="8">Cargando...</td>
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
                <h5 id="titulo_editar" class="modal-title">Nuevo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div id="form_editar" class="modal-body pb-2"> 
                <ul class="nav nav-pills nav-fill mb-3" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="personal-tab" data-bs-toggle="tab" data-bs-target="#personal-tab-pane" type="button" role="tab" aria-controls="personal-tab-pane" aria-selected="true">
                            <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-user"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" /><path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" /></svg>
                            &nbsp;Datos personales
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="laboral-tab" data-bs-toggle="tab" data-bs-target="#laboral-tab-pane" type="button" role="tab" aria-controls="laboral-tab-pane" aria-selected="false">
                            <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-briefcase"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 7m0 2a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v9a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2z" /><path d="M8 7v-2a2 2 0 0 1 2 -2h4a2 2 0 0 1 2 2v2" /><path d="M12 12l0 .01" /><path d="M3 13a20 20 0 0 0 18 0" /></svg>
                            &nbsp;Datos laborales
                        </button>
                    </li>                   
                  </ul>
                  <div class="tab-content" id="myTabContent">
                    <!-- PERSONALES-->
                    <div class="tab-pane show active" id="personal-tab-pane" role="tabpanel" aria-labelledby="personal-tab" tabindex="0">
                        <div class="row">
                            <div class="col-md-6 form-group form-required mb-3">
                                <label class="form-label">Tipo de documento</label>
                                <select id="identidad_documento_id" class="form-select validar_select">
                                    <option value="0">Seleccione...</option>
                                    @foreach ($identidad_documentos as $identidad_documento)
                                    <option value="{{ $identidad_documento->id }}">{{ $identidad_documento->abreviatura }} - {{ $identidad_documento->nombre }}</option>
                                    @endforeach  
                                </select>
                            </div>
                            <div class="col-md-6 form-group form-required mb-3">
                                <label class="form-label">Nro de documento</label>
                                <input id="nro_documento" type="text" class="form-control validar_numero" placeholder="" maxlength="190">
                            </div>  
                        </div> 
                        <div class="row">                    
                            <div class="col-md-6 form-group form-required mb-3">
                                <label class="form-label">Nombre</label>
                                <input id="nombre" type="text" class="form-control mayuscula" placeholder="" maxlength="190">
                            </div> 
                            <div class="col-md-6 form-group form-required mb-3">
                                <label class="form-label">Apellido paterno</label>
                                <input id="apaterno" type="text" class="form-control mayuscula" placeholder="" maxlength="190">
                            </div>                     
                        </div> 
                        <div class="row">                            
                            <div class="col-md-6 form-group form-required mb-3">
                                <label class="form-label">Apellido materno</label>
                                <input id="amaterno" type="text" class="form-control mayuscula" placeholder="" maxlength="190">
                            </div> 
                            <div class="col-md-6 form-group mb-3">
                                <label class="form-label">Teléfono</label>
                                <input id="telefono" type="text" class="form-control mayuscula" placeholder="" maxlength="190">
                            </div>                     
                        </div> 
                        <div class="row">
                            <div class="col-md-6 form-group mb-3">
                                <label class="form-label">Teléfono de familiar</label>
                                <input id="tel_referencia" type="text" class="form-control mayuscula" placeholder="" maxlength="190">
                            </div>  
                            <div class="col-md-6 form-group mb-3">
                                <label class="form-label">Correo</label>
                                <input id="correo" type="text" class="form-control validar_correo" placeholder="" maxlength="190">
                            </div>
                        </div> 
                        <div class="row"> 
                            <div class="col-md-6 form-group mb-3">
                                <label class="form-label">Departamento</label>
                                <select id="departamento_id" class="form-select">
                                    <option value="0">Seleccione...</option>
                                    @foreach ($departamentos as $departamento)
                                    <option value="{{ $departamento->id }}">{{ $departamento->nombre }}</option>
                                    @endforeach     
                                </select>
                            </div> 
                            <div class="col-md-6 form-group mb-3">
                                <label class="form-label">Provincia</label>
                                <select id="provincia_id" class="form-select">
                                    <option value="0">Seleccione...</option>                                    
                                </select>
                            </div>
                        </div> 
                        <div class="row">
                            <div class="col-md-6 form-group mb-3">
                                <label class="form-label">Distrito</label>
                                <select id="distrito_id" class="form-select">
                                    <option value="0">Seleccione...</option>                                    
                                </select>
                            </div> 
                            <div class="col-md-6 form-group mb-3">
                                <label class="form-label">Dirección</label>
                                <input id="direccion" type="text" class="form-control mayuscula" placeholder="" maxlength="190">
                            </div>                    
                        </div>                         
                        <div class="form-group mb-3">
                            <label class="form-label">Referencia de dirección</label>
                            <input id="dir_referencia" type="text" class="form-control mayuscula" placeholder="" maxlength="190">
                        </div>                      
                        <div class="row">
                            <div class="col-md-4 form-group mb-3">
                                <label class="form-label">Fecha de Nacimiento</label>
                                <input id="nacimiento" type="text" class="form-control validar_fecha" placeholder="dd/mm/yyyy" maxlength="190">
                            </div>
                            <div class="col-md-4 form-group mb-3">
                                <label class="form-label">Sexo</label>
                                <select id="sexo" class="form-select">
                                    <option value="0">Seleccione...</option>
                                    <option value="M">Masculino</option>
                                    <option value="F">Femenino</option>
                                </select>
                            </div>
                            <div class="col-md-4 form-group mb-3">
                                <label class="form-label">Estado civil</label>
                                <select id="civil" class="form-select">
                                    <option value="0">Seleccione...</option>
                                    <option value="S">Soltero/a</option>
                                    <option value="C">Casado/a</option>
                                    <option value="D">Divorciado/a</option>
                                    <option value="V">Viudo/a</option>
                                </select>
                            </div>
                        </div>   

                    </div>
                    <!-- LABORALES-->
                    <div class="tab-pane" id="laboral-tab-pane" role="tabpanel" aria-labelledby="laboral-tab" tabindex="0">                        
                        <div class="row">
                            <div class="col-md-6 form-group form-required mb-3">
                                <label class="form-label">Proyecto</label>
                                <select id="proyecto_id" class="form-select validar_select">
                                    <option value="0">Seleccione...</option> 
                                    @foreach ($proyectos as $proyecto)
                                    <option value="{{ $proyecto->id }}">{{ $proyecto->nombre }}</option>
                                    @endforeach                                      
                                </select>
                            </div>  
                            <div class="col-md-6 form-group form-required mb-3">
                                <label class="form-label">Sede</label>
                                <select id="sede_id" class="form-select validar_select">
                                    <option value="0">Seleccione...</option>
                                    @foreach ($sedes as $sede)
                                    <option value="{{ $sede->id }}">{{ $sede->nombre }}</option>
                                    @endforeach 
                                </select>
                            </div>   
                        </div> 
                        <div class="row">                            
                            <div class="col-md-6 form-group mb-3">
                                <label class="form-label">Area / Oficina</label>
                                <select id="area_id" class="form-select">
                                    <option value="0">Seleccione...</option>
                                    @foreach ($areas as $area)
                                    <option value="{{ $area->id }}">{{ $area->nombre }}</option>
                                    @endforeach 
                                </select>
                            </div>  
                            <div class="col-md-6 form-group mb-3">
                                <label class="form-label">Categoria</label>
                                <select id="categoria_id" class="form-select">
                                    <option value="0">Seleccione...</option>
                                    @foreach ($categorias as $categoria)
                                    <option value="{{ $categoria->id }}">{{ $categoria->nombre }}</option>
                                    @endforeach 
                                </select>
                            </div>     
                        </div> 
                        <div class="form-group mb-3">
                            <label class="form-label">Cargo</label>
                            <input id="cargo" type="text" class="form-control mayuscula" placeholder="" maxlength="190">
                        </div>
                        <div class="row"> 
                            <div class="col-md-6 form-group form-required mb-3">
                                <label class="form-label">Guardia</label>
                                <select id="guardiania_id" class="form-select validar_select">
                                    <option value="0">Seleccione...</option>
                                    @foreach ($guardianias as $guardiania)
                                    <option value="{{ $guardiania->id }}">{{ $guardiania->nombre }}</option>
                                    @endforeach 
                                </select>
                            </div>   
                            <div class="col-md-6 form-group form-required mb-3">
                                <label class="form-label">Turno</label>
                                <select id="turno_id" class="form-select validar_select">
                                    <option value="0">Seleccione...</option>
                                    @foreach ($turnos as $turno)
                                    <option value="{{ $turno->id }}">{{ $turno->nombre }}</option>
                                    @endforeach 
                                </select>
                            </div>    
                        </div> 
                        <div class="row">
                            <div class="col-md-6 form-group mb-3">
                                <label class="form-label">Fecha de inicio</label>
                                <input id="fecha_inicio" type="text" class="form-control validar_fecha" placeholder="dd/mm/yyyy" maxlength="190">
                            </div>
                            <div class="col-md-6 form-group mb-3">
                                <label class="form-label">Fecha de término</label>
                                <input id="fecha_fin" type="text" class="form-control validar_fecha" placeholder="dd/mm/yyyy" maxlength="190">
                            </div>
                        </div>
                    </div>
                </div>                                  
            </div>   
            <div class="modal-footer">
                <div>
                    <label class="form-check form-switch mb-0">
                        <input id="estado" class="form-check-input" type="checkbox" checked="">
                        <span class="form-check-label">Estado</span>
                    </label>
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