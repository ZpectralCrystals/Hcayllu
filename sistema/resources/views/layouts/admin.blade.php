<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="theme-color" content="#0054a6"/>

    <link rel="shortcut icon" href="{{ asset('img/favicon.ico') }}" />
    <link rel="icon" sizes="192x192" href="{{ asset('img/logo_entidad.png') }}">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Titulo -->
    <title>{{ config('app.name') }} - @yield('titulo')</title>
    <!-- CSS -->
    <link href="{{ asset('lib/tabler-1.0.0-beta20/css/tabler.min.css') }}" rel="stylesheet"/>
    <link href="{{ asset('lib/tabler-1.0.0-beta20/css/tabler-vendors.min.css') }}" rel="stylesheet"/>     
    <link href="{{ asset('css/admin.css?v='.config('app.version')) }}" rel="stylesheet"/>    
    @yield('css')
</head>
<body>
    @php
        $user = Auth::user();
        $rol = $user->rol;
        if(!isset($modulos_list)) {
            $modulos = request('modulos', null);
            if($modulos == null && $rol != null) {
                $modulos = $rol->modulos();
            }
            if($modulos == null) {
                $modulos = array();
            }
        } else {
            $modulos = $modulos_list;
        }

        if($user->asoc_tipo == 1) {
            $modulos['ASISTENCIA'] = array_values(array_unique(array_merge($modulos['ASISTENCIA'] ?? [], ['MARCACIONES'])));
        }
    @endphp
    <div class="page">
        <!-- HEADER PRINCIPAL -->
        <header class="navbar navbar-expand-md d-print-none" data-bs-theme="dark" >
            <div class="container-xl">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target=".menu-navegacion" aria-controls="navbar-menu" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <!-- Logo -->
                <h1 class="navbar-brand d-none-navbar-horizontal pe-0 pe-md-3">
                    <a>
                    	<img src="{{ asset('img/logo_principal_alt.png') }}" height="32" alt="Tabler" class="navbar-brand-image" >
                    </a>
                </h1>
                <!-- Menu derecha -->
                <div class="navbar-nav flex-row order-md-last">            
                    <div class="nav-item dropdown">
                    <a href="#" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown" aria-label="Open user menu">
                        <span class="avatar avatar-sm">{{ $user->siglas }}</span>
                        <div class="d-none d-xl-block ps-2">
							<div style="color: rgba(255, 255, 255, 1)">{{ $user->apodo }}</div>
							<div class="mt-1 small" style="color: rgba(255, 255, 255, 0.75)">
                                @if($user->asoc_tipo == 0)
                                {{ $rol ? $rol->nombre : 'UNDEFINED' }}
                                @else
                                {{ 'PROVEEDOR' }}
                                @endif
                            </div>
                        </div>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow" data-bs-theme="light">
                        <a href="{{ url('admin/perfil') }}" class="dropdown-item">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-user dropdown-item-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" /><path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" /></svg>
                            Perfil
                        </a>              
                        <div class="dropdown-divider my-1"></div>
                        <a href="{{ url('logout') }}" class="dropdown-item"                          
                            onclick="event.preventDefault();
                            document.getElementById('logout-form').submit();" >
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon dropdown-item-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                <path d="M7 6a7.75 7.75 0 1 0 10 0"></path>
                                <path d="M12 4l0 8"></path>
                            </svg>
                            Salir
                        </a>
                        <form id="logout-form" action="{{ url('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    </div>
                    </div>
                </div>            
                <div class="collapse navbar-collapse menu-navegacion">
                    <div class="d-flex flex-column flex-md-row flex-fill align-items-stretch align-items-md-center">
                        <ul class="navbar-nav">  
                            <!-- RETORNAR -->                             
                            <li class="nav-item">
                                <a class="nav-link pe-md-0" href="{{ url('admin') }}" title="Módulos">                                    
                                    <span class="nav-link-icon">
                                        <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-home"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l-2 0l9 -9l9 9l-2 0" /><path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7" /><path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6" /></svg>
                                    </span>    
                                    <span class="nav-link-title">
                                        Inicio
                                    </span>                                   
                                </a>
                            </li>                      
                        </ul>
                    </div>
                </div>         
            </div>
        </header>
        <!-- HEADER SECUNDARIO -->        
        <header class="navbar-expand-md">
            <div class="collapse navbar-collapse menu-navegacion">
                <div class="navbar navbar-light">
                    <div class="container-xl"> 
                        <ul class="navbar-nav">
                        <!-- EMPLEADO -->
                        @if($user->asoc_tipo == 0)
                            <!-- MODULOS -->
                            @if(!empty($modulos))
                                <!-- MANTENIMIENTO -->                            
                                @if(array_key_exists('MANTENIMIENTO', $modulos))  
                                <li class="nav-item dropdown {{ (request()->is('admin/mantenimiento*')) ? 'active' : '' }}">
                                    <a class="nav-link dropdown-toggle" href="#sistema" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button" aria-expanded="false">
                                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 10h3v-3l-3.5 -3.5a6 6 0 0 1 8 8l6 6a2 2 0 0 1 -3 3l-6 -6a6 6 0 0 1 -8 -8l3.5 3.5" /></svg>
                                        </span>
                                        <span class="nav-link-title">
                                            Mantenimiento
                                        </span>
                                    </a>
                                    <div class="dropdown-menu">
                                        @if(in_array('PROVEEDORES', $modulos['MANTENIMIENTO'])) 
                                        <a class="dropdown-item {{ (request()->is('admin/mantenimiento/proveedores*')) ? 'active' : '' }}" href="{{ url('admin/mantenimiento/proveedores') }}">
                                            <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-truck dropdown-item-icon"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 17m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" /><path d="M17 17m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" /><path d="M5 17h-2v-11a1 1 0 0 1 1 -1h9v12m-4 0h6m4 0h2v-6h-8m0 -5h5l3 5" /></svg>
                                            Proveedores
                                        </a> 
                                        @endif
                                        @if(in_array('PROYECTOS', $modulos['MANTENIMIENTO'])) 
                                        <a class="dropdown-item {{ (request()->is('admin/mantenimiento/proyectos*')) ? 'active' : '' }}" href="{{ url('admin/mantenimiento/proyectos') }}">
                                            <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-building-skyscraper dropdown-item-icon"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 21l18 0" /><path d="M5 21v-14l8 -4v18" /><path d="M19 21v-10l-6 -4" /><path d="M9 9l0 .01" /><path d="M9 12l0 .01" /><path d="M9 15l0 .01" /><path d="M9 18l0 .01" /></svg>
                                            Proyectos
                                        </a> 
                                        @endif
                                        @if(in_array('AREAS', $modulos['MANTENIMIENTO'])) 
                                        <a class="dropdown-item {{ (request()->is('admin/mantenimiento/areas*')) ? 'active' : '' }}" href="{{ url('admin/mantenimiento/areas') }}">
                                            <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-users-group dropdown-item-icon"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 13a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" /><path d="M8 21v-1a2 2 0 0 1 2 -2h4a2 2 0 0 1 2 2v1" /><path d="M15 5a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" /><path d="M17 10h2a2 2 0 0 1 2 2v1" /><path d="M5 5a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" /><path d="M3 13v-1a2 2 0 0 1 2 -2h2" /></svg>
                                            Areas
                                        </a> 
                                        @endif
                                        @if(in_array('CATEGORIAS', $modulos['MANTENIMIENTO'])) 
                                        <a class="dropdown-item {{ (request()->is('admin/mantenimiento/categorias*')) ? 'active' : '' }}" href="{{ url('admin/mantenimiento/categorias') }}">
                                            <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-brand-carbon dropdown-item-icon"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M14 10v-.2a1.8 1.8 0 0 0 -1.8 -1.8h-.4a1.8 1.8 0 0 0 -1.8 1.8v4.4a1.8 1.8 0 0 0 1.8 1.8h.4a1.8 1.8 0 0 0 1.8 -1.8v-.2" /><path d="M3 3m0 3a3 3 0 0 1 3 -3h12a3 3 0 0 1 3 3v12a3 3 0 0 1 -3 3h-12a3 3 0 0 1 -3 -3z" /></svg>
                                            Categorias
                                        </a> 
                                        @endif
                                        @if(in_array('SEDES', $modulos['MANTENIMIENTO'])) 
                                        <a class="dropdown-item {{ (request()->is('admin/mantenimiento/empresa/sede*')) ? 'active' : '' }}" href="{{ url('admin/mantenimiento/empresa/sede') }}">
                                            <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-building-estate dropdown-item-icon"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 21h18" /><path d="M19 21v-4" /><path d="M19 17a2 2 0 0 0 2 -2v-2a2 2 0 1 0 -4 0v2a2 2 0 0 0 2 2z" /><path d="M14 21v-14a3 3 0 0 0 -3 -3h-4a3 3 0 0 0 -3 3v14" /><path d="M9 17v4" /><path d="M8 13h2" /><path d="M8 9h2" /></svg>
                                            Sedes
                                        </a> 
                                        @endif
                                        @if(in_array('EMPLEADOS', $modulos['MANTENIMIENTO'])) 
                                        <a class="dropdown-item {{ (request()->is('admin/mantenimiento/empresa/empleados*')) ? 'active' : '' }}" href="{{ url('admin/mantenimiento/empresa/empleados') }}">
                                            <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-users dropdown-item-icon"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" /><path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" /><path d="M16 3.13a4 4 0 0 1 0 7.75" /><path d="M21 21v-2a4 4 0 0 0 -3 -3.85" /></svg>
                                            Empleados
                                        </a> 
                                        @endif
                                        @if(in_array('EMPLEADOS', $modulos['MANTENIMIENTO'])) 
                                        <a class="dropdown-item {{ (request()->is('admin/mantenimiento/empresa/visitantes*')) ? 'active' : '' }}" href="{{ url('admin/mantenimiento/empresa/visitantes') }}">
                                            <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-location dropdown-item-icon"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M21 3l-6.5 18a.55 .55 0 0 1 -1 0l-3.5 -7l-7 -3.5a.55 .55 0 0 1 0 -1l18 -6.5" /></svg>
                                            Visitantes
                                        </a> 
                                        @endif
                                    </div>
                                </li>
                                @endif

                                <!-- ACCESOS -->   
                                @if(array_key_exists('ACCESOS', $modulos))      
                                <li class="nav-item dropdown {{ (request()->is('admin/accesos*')) ? 'active' : '' }}">
                                    <a class="nav-link dropdown-toggle" href="#sistema" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button" aria-expanded="false">
                                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                                            <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-key"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M16.555 3.843l3.602 3.602a2.877 2.877 0 0 1 0 4.069l-2.643 2.643a2.877 2.877 0 0 1 -4.069 0l-.301 -.301l-6.558 6.558a2 2 0 0 1 -1.239 .578l-.175 .008h-1.172a1 1 0 0 1 -.993 -.883l-.007 -.117v-1.172a2 2 0 0 1 .467 -1.284l.119 -.13l.414 -.414h2v-2h2v-2l2.144 -2.144l-.301 -.301a2.877 2.877 0 0 1 0 -4.069l2.643 -2.643a2.877 2.877 0 0 1 4.069 0z" /><path d="M15 9h.01" /></svg>
                                        </span>
                                        <span class="nav-link-title">
                                            Accesos
                                        </span>
                                    </a>
                                    <div class="dropdown-menu">
                                        @if(in_array('ROLES', $modulos['ACCESOS'])) 
                                        <a class="dropdown-item {{ (request()->is('admin/accesos/roles*')) ? 'active' : '' }}" href="{{ url('admin/accesos/roles') }}">
                                            <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-lock-open dropdown-item-icon"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 11m0 2a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v6a2 2 0 0 1 -2 2h-10a2 2 0 0 1 -2 -2z" /><path d="M12 16m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" /><path d="M8 11v-5a4 4 0 0 1 8 0" /></svg>
                                            Roles y privilegios
                                        </a> 
                                        @endif
                                        @if(in_array('USUARIOS', $modulos['ACCESOS'])) 
                                        <a class="dropdown-item {{ (request()->is('admin/accesos/usuarios')) ? 'active' : '' }}" href="{{ url('admin/accesos/usuarios') }}">
                                            <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-user dropdown-item-icon"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" /><path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" /></svg>
                                            Usuarios
                                        </a>  
                                        @endif                                         
                                    </div>
                                </li>
                                @endif

                                <!-- ACTIVIDADES -->   
                                @if(array_key_exists('ACTIVIDADES', $modulos))  
                                <li class="nav-item dropdown {{ (request()->is('admin/actividades*')) ? 'active' : '' }}">
                                    <a class="nav-link dropdown-toggle" href="#sistema" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button" aria-expanded="false">
                                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                                            <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-calendar-week"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 7a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12z" /><path d="M16 3v4" /><path d="M8 3v4" /><path d="M4 11h16" /><path d="M7 14h.013" /><path d="M10.01 14h.005" /><path d="M13.01 14h.005" /><path d="M16.015 14h.005" /><path d="M13.015 17h.005" /><path d="M7.01 17h.005" /><path d="M10.01 17h.005" /></svg>
                                        </span>
                                        <span class="nav-link-title">
                                            Actividades
                                        </span>
                                    </a>
                                    <div class="dropdown-menu">
                                        @if(in_array('TURNOS', $modulos['ACTIVIDADES'])) 
                                        <a class="dropdown-item {{ (request()->is('admin/actividades/turnos*')) ? 'active' : '' }}" href="{{ url('admin/actividades/turnos') }}">
                                            <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-sun-moon dropdown-item-icon"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9.173 14.83a4 4 0 1 1 5.657 -5.657" /><path d="M11.294 12.707l.174 .247a7.5 7.5 0 0 0 8.845 2.492a9 9 0 0 1 -14.671 2.914" /><path d="M3 12h1" /><path d="M12 3v1" /><path d="M5.6 5.6l.7 .7" /><path d="M3 21l18 -18" /></svg>
                                            Turnos
                                        </a>
                                        <a class="dropdown-item {{ (request()->is('admin/actividades/horarios*')) ? 'active' : '' }}" href="{{ url('admin/actividades/horarios') }}">
                                            <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-clock-cog dropdown-item-icon"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M21 12a9 9 0 1 0 -9.002 9" /><path d="M19.001 19m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" /><path d="M19.001 15.5v1.5" /><path d="M19.001 21v1.5" /><path d="M22.032 17.25l-1.299 .75" /><path d="M17.27 20l-1.3 .75" /><path d="M15.97 17.25l1.3 .75" /><path d="M20.733 20l1.3 .75" /><path d="M12 7v5l2 2" /></svg>
                                            Horarios
                                        </a>                                    
                                        @endif
                                        @if(in_array('GUARDIANIAS', $modulos['ACTIVIDADES'])) 
                                        <a class="dropdown-item {{ (request()->is('admin/actividades/guardias*')) ? 'active' : '' }}" href="{{ url('admin/actividades/guardias') }}">
                                            <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-calendar-cog dropdown-item-icon"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 21h-6a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v5" /><path d="M16 3v4" /><path d="M8 3v4" /><path d="M4 11h16" /><path d="M19.001 19m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" /><path d="M19.001 15.5v1.5" /><path d="M19.001 21v1.5" /><path d="M22.032 17.25l-1.299 .75" /><path d="M17.27 20l-1.3 .75" /><path d="M15.97 17.25l1.3 .75" /><path d="M20.733 20l1.3 .75" /></svg>
                                            Guardias
                                        </a>  
                                        @endif    
                                        @if(in_array('PROGRAMACION', $modulos['ACTIVIDADES'])) 
                                        <a class="dropdown-item {{ (request()->is('admin/actividades/empleados*')) ? 'active' : '' }}" href="{{ url('admin/actividades/empleados') }}">
                                            <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-user-cog dropdown-item-icon"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" /><path d="M6 21v-2a4 4 0 0 1 4 -4h2.5" /><path d="M19.001 19m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" /><path d="M19.001 15.5v1.5" /><path d="M19.001 21v1.5" /><path d="M22.032 17.25l-1.299 .75" /><path d="M17.27 20l-1.3 .75" /><path d="M15.97 17.25l1.3 .75" /><path d="M20.733 20l1.3 .75" /></svg>
                                            Empleados
                                        </a>  
                                        @endif  
                                        @if(in_array('PROGRAMACION', $modulos['ACTIVIDADES'])) 
                                        <a class="dropdown-item {{ (request()->is('admin/actividades/visitantes*')) ? 'active' : '' }}" href="{{ url('admin/actividades/visitantes') }}">
                                            <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-location-cog dropdown-item-icon"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 18l-2 -4l-7 -3.5a.55 .55 0 0 1 0 -1l18 -6.5l-3.14 8.697" /><path d="M19.001 19m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" /><path d="M19.001 15.5v1.5" /><path d="M19.001 21v1.5" /><path d="M22.032 17.25l-1.299 .75" /><path d="M17.27 20l-1.3 .75" /><path d="M15.97 17.25l1.3 .75" /><path d="M20.733 20l1.3 .75" /></svg>
                                            Visitantes
                                        </a>  
                                        @endif 
                                    </div>
                                </li>
                                @endif

                                <!-- ASISTENCIA -->   
                                @if(array_key_exists('ASISTENCIA', $modulos))  
                                <li class="nav-item dropdown {{ (request()->is('admin/asistencia*')) ? 'active' : '' }}">
                                    <a class="nav-link dropdown-toggle" href="#sistema" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button" aria-expanded="false">
                                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                                            <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-checklist"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9.615 20h-2.615a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h8a2 2 0 0 1 2 2v8" /><path d="M14 19l2 2l4 -4" /><path d="M9 8h4" /><path d="M9 12h2" /></svg>
                                        </span>
                                        <span class="nav-link-title">
                                            Asistencia
                                        </span>
                                    </a>
                                    <div class="dropdown-menu">
                                        @if(in_array('MARCACIONES', $modulos['ASISTENCIA'])) 
                                        <a class="dropdown-item {{ (request()->is('admin/asistencia/marcaciones*')) ? 'active' : '' }}" href="{{ url('admin/asistencia/marcaciones') }}">
                                            <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-qrcode dropdown-item-icon"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 4m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z" /><path d="M7 17l0 .01" /><path d="M14 4m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z" /><path d="M7 7l0 .01" /><path d="M4 14m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z" /><path d="M17 7l0 .01" /><path d="M14 14l3 0" /><path d="M20 14l0 .01" /><path d="M14 14l0 3" /><path d="M14 20l3 0" /><path d="M17 17l3 0" /><path d="M20 17l0 3" /></svg>
                                            Marcaciones
                                        </a>                                                                            
                                        @endif
                                        @if(in_array('RESTRICCIONES', $modulos['ASISTENCIA'])) 
                                        <a class="dropdown-item {{ (request()->is('admin/asistencia/restricciones*')) ? 'active' : '' }}" href="{{ url('admin/asistencia/restricciones') }}">
                                            <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-notes-off dropdown-item-icon"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 3h10a2 2 0 0 1 2 2v10m0 4a2 2 0 0 1 -2 2h-10a2 2 0 0 1 -2 -2v-14" /><path d="M11 7h4" /><path d="M9 11h2" /><path d="M9 15h4" /><path d="M3 3l18 18" /></svg>
                                            Restricciones
                                        </a> 
                                        @endif   
                                        @if(in_array('ATENCIONES', $modulos['ASISTENCIA'])) 
                                        <a class="dropdown-item {{ (request()->is('admin/asistencia/atenciones*')) ? 'active' : '' }}" href="{{ url('admin/asistencia/atenciones') }}">
                                            <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-clock-star dropdown-item-icon"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M20.982 11.436a9 9 0 1 0 -9.966 9.51" /><path d="M17.8 20.817l-2.172 1.138a.392 .392 0 0 1 -.568 -.41l.415 -2.411l-1.757 -1.707a.389 .389 0 0 1 .217 -.665l2.428 -.352l1.086 -2.193a.392 .392 0 0 1 .702 0l1.086 2.193l2.428 .352a.39 .39 0 0 1 .217 .665l-1.757 1.707l.414 2.41a.39 .39 0 0 1 -.567 .411l-2.172 -1.138z" /><path d="M12 7v5l1 1" /></svg>
                                            Asistencia y atenciones
                                        </a> 
                                        @endif                                       
                                    </div>
                                </li>
                                @endif

                                <!-- ALIMENTACIÓN -->   
                                @if(array_key_exists('ALIMENTACION', $modulos))  
                                <li class="nav-item dropdown {{ (request()->is('admin/alimentacion*')) ? 'active' : '' }}">
                                    <a class="nav-link dropdown-toggle" href="#sistema" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button" aria-expanded="false">
                                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                                            <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-chef-hat"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 3c1.918 0 3.52 1.35 3.91 3.151a4 4 0 0 1 2.09 7.723l0 7.126h-12v-7.126a4 4 0 1 1 2.092 -7.723a4 4 0 0 1 3.908 -3.151z" /><path d="M6.161 17.009l11.839 -.009" /></svg>
                                        </span>
                                        <span class="nav-link-title">
                                            Alimentación
                                        </span>
                                    </a>
                                    <div class="dropdown-menu">
                                        @if(in_array('RANCHOFRIO', $modulos['ALIMENTACION']))                                        
                                        <a class="dropdown-item {{ (request()->is('admin/alimentacion/ranchofrio*')) ? 'active' : '' }}" href="{{ url('admin/alimentacion/ranchofrio') }}">
                                            <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-basket dropdown-item-icon"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 14a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" /><path d="M5.001 8h13.999a2 2 0 0 1 1.977 2.304l-1.255 7.152a3 3 0 0 1 -2.966 2.544h-9.512a3 3 0 0 1 -2.965 -2.544l-1.255 -7.152a2 2 0 0 1 1.977 -2.304z" /><path d="M17 10l-2 -6" /><path d="M7 10l2 -6" /></svg>
                                            Rancho frío
                                        </a>                                         
                                        @endif                                                                 
                                    </div>
                                </li>
                                @endif

                                <!-- HOSPEDAJE -->
                                @if(array_key_exists('HOSPEDAJE', $modulos))  
                                <li class="nav-item dropdown {{ (request()->is('admin/hospedaje*')) ? 'active' : '' }}">
                                    <a class="nav-link dropdown-toggle" href="#sistema" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button" aria-expanded="false">
                                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                                            <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-hotel-service"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M8.5 10a1.5 1.5 0 0 1 -1.5 -1.5a5.5 5.5 0 0 1 11 0v10.5a2 2 0 0 1 -2 2h-7a2 2 0 0 1 -2 -2v-2c0 -1.38 .71 -2.444 1.88 -3.175l4.424 -2.765c1.055 -.66 1.696 -1.316 1.696 -2.56a2.5 2.5 0 1 0 -5 0a1.5 1.5 0 0 1 -1.5 1.5z" /></svg>
                                        </span>
                                        <span class="nav-link-title">
                                            Hospedaje
                                        </span>
                                    </a>
                                    <div class="dropdown-menu">
                                        @if(in_array('ASIGNACION', $modulos['HOSPEDAJE']))                                        
                                        <a class="dropdown-item {{ (request()->is('admin/hospedaje/asignacion*')) ? 'active' : '' }}" href="{{ url('admin/hospedaje/asignacion') }}">
                                            <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-input-check dropdown-item-icon"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M20 13v-4a2 2 0 0 0 -2 -2h-12a2 2 0 0 0 -2 2v5a2 2 0 0 0 2 2h6" /><path d="M15 19l2 2l4 -4" /></svg>
                                            Asignación de hospedaje
                                        </a>                                         
                                        @endif                                                                 
                                    </div>
                                </li>
                                @endif


                                <!-- REPORTES -->   
                                @if(array_key_exists('REPORTES', $modulos))  
                                    @if(in_array('REPORTES', $modulos['REPORTES'])) 
                                    <li class="nav-item {{ (request()->is('admin/reportes*')) ? 'active' : '' }}">
                                        <a class="nav-link" href="{{ url('admin/reportes') }}">
                                            <span class="nav-link-icon d-md-none d-lg-inline-block">
                                                <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-file-spreadsheet"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M14 3v4a1 1 0 0 0 1 1h4" /><path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" /><path d="M8 11h8v7h-8z" /><path d="M8 15h8" /><path d="M11 11v7" /></svg>
                                            </span>
                                            <span class="nav-link-title">
                                                Reportes
                                            </span>
                                        </a>
                                    </li>
                                    @endif  
                                </li>
                                @endif

                            @endif

                        <!-- PROVEEDOR -->
                        @elseif($user->asoc_tipo == 1)
                            <li class="nav-item {{ (request()->is('admin/asistencia/marcaciones*')) ? 'active' : '' }}">
                                <a class="nav-link" href="{{ url('admin/asistencia/marcaciones') }}">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-qrcode"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 4m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z" /><path d="M7 17l0 .01" /><path d="M14 4m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z" /><path d="M7 7l0 .01" /><path d="M4 14m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z" /><path d="M17 7l0 .01" /><path d="M14 14l3 0" /><path d="M20 14l0 .01" /><path d="M14 14l0 3" /><path d="M14 20l3 0" /><path d="M17 17l3 0" /><path d="M20 17l0 3" /></svg>
                                    </span>
                                    <span class="nav-link-title">
                                        Marcaciones
                                    </span>
                                </a>
                            </li>
                        @endif 
                        </ul>
                    </div>
                </div>
            </div>
        </header>        
        <!--PAGINA-->
        <div class="page-wrapper position-relative">
            <!--CONTENIDO-->
            @yield('contenido')
            <!--FOOTER-->
            <footer class="footer footer-transparent d-print-none">
            <div class="container-xl">
                <div class="row text-center align-items-center flex-row-reverse">
                    <div class="col-lg-auto ms-lg-auto">
                        <ul class="list-inline list-inline-dots mb-0">
                            <li class="list-inline-item"><a class="link-secondary">Versión {{ config('app.version') }}</a> </li>
                            <li class="list-inline-item">
                                <a href="https://www.linkedin.com/in/jos%C3%A9-cortijo-bellido-49a513b5/" target="_blank" class="link-secondary" rel="noopener">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon text-primary icon-inline" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 7l5 5l-5 5" /><line x1="12" y1="19" x2="19" y2="19" /></svg>
                                    Developer
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="col-12 col-lg-auto mt-3 mt-lg-0">
                        <ul class="list-inline list-inline-dots mb-0">
                            <li class="list-inline-item">
                                Copyright © 2025                                      
                            </li>
                            <li class="list-inline-item">                    
                                <a class="link-secondary">{{ config('app.organization') }}</a>                   
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            </footer>
            <!-- CARGANDO -->
            <div id="cargando_pagina" class="cargando">
                <div class="text-center pt-5">
                    <div class="spinner-border text-blue align-middle" role="status"></div> <b class="align-middle ps-1">Cargando...</b>
                </div>
            </div>
        </div>
    </div>
    <!-- ALERTA -->
    <div id="mensaje_container"></div>
    <!-- MODAL -->
    @yield('modal')
    <!-- JS -->
    <script src="{{ asset('lib/jquery-3.6.3.min.js') }}"></script>
    <script src="{{ asset('lib/tabler-1.0.0-beta20/js/tabler.min.js') }}"></script>
    <script src="{{ asset('js/admin.js?v='.config('app.version')) }}"></script>
    <script type="text/javascript">
        $.ajaxSetup({
          headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          }
        });
    </script>
    @yield('js')   
</body>
</html>
