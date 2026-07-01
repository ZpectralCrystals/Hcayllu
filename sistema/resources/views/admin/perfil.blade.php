@extends('layouts.admin')

@section('titulo', 'Perfil de usuario')

@section('js')
<script src="{{ asset('js/perfil.js') }}" type="text/javascript"></script>
@endsection

@section('contenido')
<div class="container-xl">
    <!-- Page title -->
    <div class="page-header">
        <div class="row align-items-center mw-100">
            <div class="col">
                <div>
                    <ol class="breadcrumb breadcrumb-alternate" aria-label="breadcrumbs">
                    <li class="breadcrumb-item"><a href="{{ url('admin') }}">Inicio</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Perfil</li>
                    </ol>
                </div>
                <h2 class="page-title">Perfil de usuario</h2>
            </div>            
        </div>
    </div>
</div>
<div class="page-body">
    <div class="container-xl">
        <div>
            @if(session('restablecer'))
            <div class="alert alert-important alert-success alert-dismissible mb-3" role="alert">                
                <div>Se ha cambiado la contraseña correctamente.</div>                
                <a class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="close"></a>
            </div>
            @endif

            @if ($errors->any())
            <div class="alert alert-important alert-danger alert-dismissible mb-3" role="alert">                
                <div>
                    <ul style="margin: 0; padding: 0; list-style: none;">
                        @foreach ($errors->all() as $error)
                        <li class="lh-1 my-1">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>                
                <a class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="close"></a>
            </div>
            @endif
        </div>
        <div class="row">
            <div class="col-md-3">
                <div class="card mb-3">
                    <div class="card-body p-4 text-center">
                        <span class="avatar avatar-xl mb-3 avatar-rounded">{{ $user->siglas }}</span>
                        <h3 class="m-0 mb-1">{{ $user->apodo }}</h3>
                        <div class="mt-3">                           
                            <span class="badge bg-green-lt">{{ $user->rol->nombre }}</span>                           
                        </div>
                    </div>                    
                </div>
                <div class="mb-3">
                    <button class="btn btn-outline-primary w-100" onclick="modificar_password();">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><rect x="5" y="11" width="14" height="10" rx="2" /><circle cx="12" cy="16" r="1" /><path d="M8 11v-4a4 4 0 0 1 8 0v4" /></svg>
                            Cambiar contraseña
                    </button>
                </div>                
            </div>
            <div class="col-md-9">                
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Datos de usuario</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Nombre</label>
                                <input type="text" class="form-control" value="{{ $empleado->nombre }}" disabled>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Apellido Paterno</label>
                                <input type="text" class="form-control" value="{{ $empleado->apaterno }}" disabled>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Apellido Materno</label>
                                <input type="text" class="form-control" value="{{ $empleado->amaterno }}" disabled>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Correo</label>
                                <input type="text" class="form-control" value="{{ $user->email }}" disabled>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Fecha de registro</label>
                                <input type="text" class="form-control" value="{{ $user->created_at ? $user->created_at->format('d/m/Y H:i') : '' }}" disabled>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Última modificación</label>
                                <input type="text" class="form-control" value="{{ $user->updated_at ? $user->updated_at->format('d/m/Y H:i') : '' }}" disabled>
                            </div>
                        </div>                       
                    </div>
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table table-bordered table-striped border-top">
                            <thead>
                                <tr>
                                    <th>Módulo</th>
                                    <th>Submódulo</th>
                                    <th class="w-1">Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($modulos as $modulo)
                                    @foreach ($modulo->submodulos as $submodulo)
                                <tr>
                                    <td>{{ $modulo->titulo }}</td>
                                    <td>{{ $submodulo->titulo }}</td>                                    
                                    <td class="text-center">
                                        @php
                                            $acceso = false;
                                            foreach ($privilegios as $privilegio) {
                                                if($privilegio->submodulo_id == $submodulo->id) {
                                                    $acceso = true;
                                                    break;
                                                }
                                            }
                                        @endphp
                                        @if($acceso)
                                        <span class="text-success">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-checkbox" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                <path d="M9 11l3 3l8 -8"></path>
                                                <path d="M20 12v6a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h9"></path>
                                             </svg>
                                        </span>
                                        @else
                                        <span class="text-muted">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-square" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                <path d="M3 3m0 2a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v14a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2z"></path>
                                             </svg>
                                        </span>
                                        @endif
                                    </td>
                                </tr>
                                    @endforeach                                    
                                @endforeach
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
<!-- MODAL CAMBIAR PASSWORD -->
<div id="renovar" class="modal modal-blur fade" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <form class="card card-md" method="POST" action="{{ url('password') }}" autocomplete="off" onsubmit="return guardar_password(event);">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Cambiar Contraseña</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div id="form_renovar" class="modal-body">
                    <div class="form-group form-required mb-3">
                        <label class="form-label">
                            Contraseña anterior   
                        </label>
                        <input id="p_password_old" type="password" placeholder="" name="password_old" maxlength="191" class="form-control">
                    </div>
                    <div class="row">
                        <div class="form-group form-required col-md-6 mb-3">
                            <label class="form-label">
                                Nueva Contraseña
                            </label>
                            <input id="p_password" type="password" placeholder="" name="password" maxlength="191" class="form-control validar_minimo:8">
                        </div>
                        <div class="form-group form-required col-md-6 mb-3">
                            <label class="form-label">
                                Confirmar Contraseña
                            </label>
                            <input id="p_password_confirmation" type="password" placeholder="" name="password_confirmation" maxlength="191" class="form-control validar_igual:p_password">
                        </div>
                    </div> 
                </div>   
                <div class="modal-footer">
                    <button type="button" class="btn" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-device-floppy" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M6 4h10l4 4v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2" /><path d="M12 14m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" /><path d="M14 4l0 4l-6 0l0 -4" /></svg>
                        Guardar
                    </button>
                </div>  
            </form>     
        </div>
    </div>
</div>
@endsection