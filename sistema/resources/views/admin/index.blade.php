@extends('layouts.admin')

@section('titulo', 'Inicio')

@section('contenido')
<div class="container-xl">
    <!-- Page title -->
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col">
                <div class="page-pretitle">
                    {{ config('app.organization') }}
                </div>
                <h2 class="page-title">
                    {{ config('app.name') }}
                </h2>
            </div>            
        </div>
    </div>
</div>
<div class="page-body">
    <div class="container-xl">
        <div class="row">
            <div class="col-md-3">
                <div class="card mb-3">
                    <div class="card-body">
                        <h3 class="card-title">Procedimiento</h3>
                        <ul class="steps steps-counter steps-vertical">
                            <li class="step-item">
                                <div class="h4 m-0">Configurar turnos</div>
                                <div class="text-secondary">Registre un turno y establezca los horarios de trabajo.</div>
                            </li>
                            <li class="step-item">
                                <div class="h4 m-0">Guardias</div>
                                <div class="text-secondary">Establezca la distribución de días de trabajo y días libres para las guardias.</div>
                            </li>
                            <li class="step-item">
                                <div class="h4 m-0">Programación de empleados</div>
                                <div class="text-secondary">Configure la distribución de días de trabajo para cada empleado según su guardia.</div>
                            </li>   
                            <li class="step-item">
                                <div class="h4 m-0">Calcular asistencia</div>
                                <div class="text-secondary">Calcule la asistencia del personal de las marcaciones registradas.</div>
                            </li> 
                            <li class="step-item">
                                <div class="h4 m-0">Reportes</div>
                                <div class="text-secondary">Genere reportes de la asistencia y servicios prestados del personal.</div>
                            </li>                          
                        </ul>
                    </div>                   
                </div>    
            </div>   
            <div class="col-md-3">
                <div class="card card-sm mb-3">
                    <div class="card-body">
                        <div class="row align-items-center">
                                <div class="col-auto">
                                    <span class="bg-primary text-white avatar">
                                        <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-calendar-cog"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 21h-6a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v5" /><path d="M16 3v4" /><path d="M8 3v4" /><path d="M4 11h16" /><path d="M19.001 19m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" /><path d="M19.001 15.5v1.5" /><path d="M19.001 21v1.5" /><path d="M22.032 17.25l-1.299 .75" /><path d="M17.27 20l-1.3 .75" /><path d="M15.97 17.25l1.3 .75" /><path d="M20.733 20l1.3 .75" /></svg>
                                    </span>
                                </div>
                            <div class="col">
                                <div class="font-weight-medium">
                                    Última guardia programada
                                </div>
                                <div class="text-secondary">
                                    {{ $ultimo_guardia != null ? $ultimo_guardia->fecha_fin->format('d/m/Y') : 'PENDIENTE' }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card card-sm mb-3">
                    <div class="card-body">
                        <div class="row align-items-center">
                                <div class="col-auto">
                                    <span class="bg-green text-white avatar">
                                        <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-calendar-user"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 21h-6a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v4.5" /><path d="M16 3v4" /><path d="M8 3v4" /><path d="M4 11h16" /><path d="M19 17m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" /><path d="M22 22a2 2 0 0 0 -2 -2h-2a2 2 0 0 0 -2 2" /></svg>
                                    </span>
                                </div>
                            <div class="col">
                                <div class="font-weight-medium">
                                    Última programación de empleado
                                </div>
                                <div class="text-secondary">
                                    {{ $ultima_empleado != null ? $ultima_empleado->fecha_fin->format('d/m/Y') : 'PENDIENTE' }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>  
                <div class="card card-sm mb-3">
                    <div class="card-body">
                        <div class="row align-items-center">
                                <div class="col-auto">
                                    <span class="bg-purple text-white avatar">
                                        <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-checklist"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9.615 20h-2.615a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h8a2 2 0 0 1 2 2v8" /><path d="M14 19l2 2l4 -4" /><path d="M9 8h4" /><path d="M9 12h2" /></svg>
                                    </span>
                                </div>
                            <div class="col">
                                <div class="font-weight-medium">
                                    Última asistencia calculada
                                </div>
                                <div class="text-secondary">
                                    {{ $ultimo_asistencia != null ? $ultimo_asistencia->fecha->format('d/m/Y') : 'PENDIENTE' }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div> 
                <div style="height: 50px;">
                
                </div> 
                <a href="#" target="_blank" class="card card-link card-sm mb-3">
                    <div class="card-body">
                        <div class="row align-items-center">
                                <div class="col-auto">
                                    <span class="bg-red text-white avatar">
                                        <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="currentColor"  class="icon icon-tabler icons-tabler-filled icon-tabler-brand-youtube"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M18 3a5 5 0 0 1 5 5v8a5 5 0 0 1 -5 5h-12a5 5 0 0 1 -5 -5v-8a5 5 0 0 1 5 -5zm-9 6v6a1 1 0 0 0 1.514 .857l5 -3a1 1 0 0 0 0 -1.714l-5 -3a1 1 0 0 0 -1.514 .857z" /></svg>
                                    </span>
                                </div>
                            <div class="col">
                                <div class="font-weight-medium">
                                    Video Tutorial
                                </div>
                                <div class="text-secondary lh-1">
                                    Ver video tutorial de uso del sistema.
                                </div>
                            </div>
                        </div>
                    </div>
                </a> 
                
                
            </div>    
        </div>
    </div>
</div>
@endsection