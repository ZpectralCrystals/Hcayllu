@extends('layouts.admin')
@section('titulo', 'Registro de usuarios')

@section('css')
<link href="{{ asset('lib/select2/css/select2.min.css') }}" rel="stylesheet">
<link href="{{ asset('lib/select2/css/select2-bootstrap4.min.css') }}" rel="stylesheet">
<link href="{{ asset('css/select2fix.css?v='.config('app.version')) }}" rel="stylesheet">
@endsection

@section('js')
<script src="{{ asset('lib/datatables/datatables.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('lib/select2/js/select2.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('lib/select2/js/i18n/es.js') }}" type="text/javascript"></script>
<script src="{{ asset('js/administrativo/accesos/usuarios.js?v='.config('app.version')) }}" type="text/javascript"></script>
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
                        <li class="breadcrumb-item">Accesos</li>
                        <li class="breadcrumb-item active" aria-current="page">Usuarios</li>
                    </ol>
                </div>
                <h2 class="page-title">
                    Registro de usuarios
                </h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">       
                    <div class="dropdown">                        
                        <button class="btn btn-primary btn-responsivo" type="button"  data-bs-toggle="dropdown" aria-expanded="false">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="12" y1="5" x2="12" y2="19" /><line x1="5" y1="12" x2="19" y2="12" /></svg>
                            <span class="btn-texto">Agregar</span> 
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a href="javascript:void(0);" class="dropdown-item" onclick="nuevo_empresa();">
                                    <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-building dropdown-item-icon"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 21l18 0" /><path d="M9 8l1 0" /><path d="M9 12l1 0" /><path d="M9 16l1 0" /><path d="M14 8l1 0" /><path d="M14 12l1 0" /><path d="M14 16l1 0" /><path d="M5 21v-16a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v16" /></svg>
                                    Usuario de empresa
                                </a>
                            </li>
                            <li>
                                <a href="javascript:void(0);" class="dropdown-item" onclick="nuevo_proveedor();">
                                    <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-truck dropdown-item-icon"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 17m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" /><path d="M17 17m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" /><path d="M5 17h-2v-11a1 1 0 0 1 1 -1h9v12m-4 0h6m4 0h2v-6h-8m0 -5h5l3 5" /></svg>
                                    Usuario de proveedor
                                </a>
                            </li>
                        </ul>
                      </div>            
                    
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
                    <div class="card-header pb-1 bg_header">
                        <div class="w-100">
                            <div class="row">                                
                                <div class="col-md-3 select_label_container mb-2">
                                    <div class="select_label_min">TIPO DE USUARIO</div>
                                    <select id="tipo_usuario_select" class="form-select" title="TIPO DE USUARIO">
                                        <option value="-1">TIPO - TODOS</option>
                                        <option value="0">DE EMPRESA</option>
                                        <option value="1">DE PROVEEDOR</option>
                                    </select>
                                </div> 
                            </div>
                        </div>
                    </div>                 
                    <div id="t_principal">
                        <table id="t_usuario" class="table card-table table-vcenter text-nowrap datatable" width="100%">
                            <thead>
                                <tr>    
                                    <th>USUARIO</th>
                                    <th>TIPO</th>
                                    <th>ORIGEN</th>
                                    <th>NOMBRE</th>                                    
                                    <th>ROL</th>
                                    <th>CORREO</th>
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
<!-- MODAL NUEVO -->
<div id="nuevo_empresa" class="modal modal-blur fade" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Nuevo usuario de empresa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div id="form_nuevo_empresa" class="modal-body pb-2">
                <div class="form-group form-required mb-3">
                    <label class="form-label">Empresa \ Empleado</label>
                    <select id="empresa_empleado_id" class="form-select validar_select">
                        <option value="0">Seleccione...</option>                        
                    </select>
                </div> 
                <div class="form-group form-required mb-3">
                    <label class="form-label">Rol</label>
                    <select id="rol_id" class="form-select validar_select">
                        <option value="0">Seleccione...</option>
                        @foreach ($roles as $rol)
                        <option value="{{ $rol->id }}">{{ $rol->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group form-required mb-3">
                    <label class="form-label">Correo</label>
                    <input id="e_email" type="email" class="form-control validar_correo">
                </div> 
                <div class="row">
                    <div class="col-md-6 form-group form-required mb-3">
                        <label class="form-label">Contraseña</label>
                        <div class="input-group input-group-flat">
                            <input  id="e_password" type="password" class="form-control validar_minimo:8"  autocomplete="off">
                            <span class="input-group-text">
                                <a href="#" class="link-secondary show_password">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-1"><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"></path><path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"></path></svg>
                                </a>
                            </span>
                        </div>
                    </div> 
                    <div class="col-md-6 form-group form-required mb-3">
                        <label class="form-label">Confirmar Contraseña</label>   
                        <div class="input-group input-group-flat">
                            <input  id="e_password_confirmed" type="password" class="form-control validar_igual:e_password"  autocomplete="off">
                            <span class="input-group-text">
                                <a href="#" class="link-secondary show_password">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-1"><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"></path><path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"></path></svg>
                                </a>
                            </span>
                        </div>
                    </div> 
                </div>                
            </div>   
            <div class="modal-footer">                
                <button type="button" class="btn" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="guardar_empresa_nuevo()">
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

<div id="nuevo_proveedor" class="modal modal-blur fade" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Nuevo usuario de proveedor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div id="form_nuevo_proveedor" class="modal-body pb-2">
                <div class="form-group form-required mb-3">
                    <label class="form-label">Proveedor \ Empleado</label>
                    <select id="proveedor_empleado_id" class="form-select validar_select">
                        <option value="0">Seleccione...</option>                        
                    </select>
                </div>
                <div class="form-group form-required mb-3">
                    <label class="form-label">Correo</label>
                    <input id="p_email" type="email" class="form-control validar_correo">
                </div> 
                <div class="row">
                    <div class="col-md-6 form-group form-required mb-3">
                        <label class="form-label">Contraseña</label>  
                        <div class="input-group input-group-flat">
                            <input  id="p_password" type="password" class="form-control validar_minimo:8"  autocomplete="off">
                            <span class="input-group-text">
                                <a href="#" class="link-secondary show_password">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-1"><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"></path><path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"></path></svg>
                                </a>
                            </span>
                        </div>
                    </div> 
                    <div class="col-md-6 form-group form-required mb-3">
                        <label class="form-label">Confirmar Contraseña</label>
                        <div class="input-group input-group-flat">
                            <input  id="p_password_confirmed" type="password" class="form-control validar_igual:p_password"  autocomplete="off">
                            <span class="input-group-text">
                                <a href="#" class="link-secondary show_password">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-1"><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"></path><path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"></path></svg>
                                </a>
                            </span>
                        </div>
                    </div> 
                </div>                
            </div>   
            <div class="modal-footer">                
                <button type="button" class="btn" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="guardar_proveedor_nuevo()">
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

<!-- MODAL MODIFICAR -->
<div id="modificar_empresa" class="modal modal-blur fade" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Modifcar usuario de empresa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div id="form_empresa_modificar" class="modal-body">    
                <div class="form-group mb-3">
                    <label class="form-label">Usuario</label>
                    <input id="me_apodo" type="text" class="form-control" disabled>
                </div>              
                <div class="form-group form-required">
                    <label class="form-label">Rol</label>
                    <select id="m_rol_id" class="form-select validar_select">
                        <option value="0">Seleccione...</option>
                        @foreach ($roles as $rol)
                        <option value="{{ $rol->id }}">{{ $rol->nombre }}</option>
                        @endforeach
                    </select>
                </div>                   
            </div>   
            <div class="modal-footer">
                <div>
                    <label class="form-check form-switch mb-0">
                        <input id="e_estado" class="form-check-input" type="checkbox" checked="">
                        <span class="form-check-label">Activo</span>
                    </label>
                </div>
                <button type="button" class="btn ms-auto" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="guardar_empresa_modificar()">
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

<div id="modificar_proveedor" class="modal modal-blur fade" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Modifcar usuario de proveedor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div id="form_proveedor_modificar" class="modal-body">    
                <div class="form-group mb-3">
                    <label class="form-label">Usuario</label>
                    <input id="mp_apodo" type="text" class="form-control" disabled>
                </div>
            </div>   
            <div class="modal-footer">
                <div>
                    <label class="form-check form-switch mb-0">
                        <input id="p_estado" class="form-check-input" type="checkbox" checked="">
                        <span class="form-check-label">Activo</span>
                    </label>
                </div>
                <button type="button" class="btn ms-auto" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="guardar_proveedor_modificar()">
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


<!-- MODAL PASSWORD -->
<div id="m_password" class="modal modal-blur fade" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Cambiar contraseña</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div id="form_password" class="modal-body"> 
                <div class="form-group mb-3">
                    <label class="form-label">Usuario</label>
                    <input id="p_apodo" type="text" class="form-control" disabled>
                </div> 
                <div class="form-group form-required mb-3">
                    <label class="form-label">Contraseña</label>  
                    <div class="input-group input-group-flat">
                        <input  id="pchange" type="password" class="form-control validar_minimo:8"  autocomplete="off">
                        <span class="input-group-text">
                            <a href="#" class="link-secondary show_password">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-1"><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"></path><path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"></path></svg>
                            </a>
                        </span>
                    </div>
                </div> 
                <div class="form-group form-required">
                    <label class="form-label">Confirmar Contraseña</label> 
                    <div class="input-group input-group-flat">
                        <input  id="pchange_confirmed" type="password" class="form-control validar_igual:pchange"  autocomplete="off">
                        <span class="input-group-text">
                            <a href="#" class="link-secondary show_password">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-1"><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"></path><path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"></path></svg>
                            </a>
                        </span>
                    </div>
                </div> 
            </div>   
            <div class="modal-footer">                
                <button type="button" class="btn" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="guardar_password()">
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