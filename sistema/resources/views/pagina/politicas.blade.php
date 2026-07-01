@extends('layouts.pagina')

@section('titulo', 'Políticas')

@section('contenido')

<!-- Banner -->
<div id="banner-area" class="banner-area" style="background-image:url(img/banner/banner1.jpg)">
  <div class="banner-text">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <div class="banner-heading">
            <h1 class="banner-title">Políticas</h1>
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb justify-content-center">
                <li class="breadcrumb-item"><a href="{{ url('/') }}">Inicio</a></li>
                <li class="breadcrumb-item active" aria-current="page">Políticas</li>
              </ol>
            </nav>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<section id="main-container" class="main-container pb-5">
  <div class="container">

    <h3 class="text-center mb-4">Documentos Institucionales</h3>

    <div class="row justify-content-center">
      <div class="col-lg-10">

        {{-- ===================== --}}
        {{--   POLÍTICAS SIG       --}}
        {{-- ===================== --}}
        
        <div class="card mb-4 shadow-sm border-0">
          <div class="card-header text-white d-flex justify-content-between align-items-center" style="background-color:#413d9c;">
            <span><i class="fas fa-folder-open mr-2"></i> Políticas del Sistema Integrado de Gestión (SIG)</span>
            <span class="badge badge-light">3 documentos</span>
        </div>

          <ul class="list-group list-group-flush">

            <li class="list-group-item d-flex justify-content-between align-items-center">
              <div>
                <i class="fas fa-file-pdf mr-2 text-danger"></i>
                <strong>HC-SIG-POL-001</strong><br>
                <small class="text-muted">Política de Seguridad, Salud en el Trabajo, Medio Ambiente y Calidad</small>
              </div>
              <a href="{{ asset('politica/HC-SIG-POL-001_POLITICA_DE_SEGURIDAD_SALUD_EN_EL_TRABAJO_MEDIO_AMBIENTE_Y_CALIDAD.pdf') }}" 
                 target="_blank" class="btn btn-outline-primary btn-sm">
                Ver PDF
              </a>
            </li>

            <li class="list-group-item d-flex justify-content-between align-items-center">
              <div>
                <i class="fas fa-file-pdf mr-2 text-danger"></i>
                <strong>HC-SIG-POL-002</strong><br>
                <small class="text-muted">Política de Hostigamiento Sexual</small>
              </div>
              <a href="{{ asset('politica/HC-SIG-POL-002_POLITICA_DE_HOSTIGAMIENTO_SEXUAL.pdf') }}" 
                 target="_blank" class="btn btn-outline-primary btn-sm">
                Ver PDF
              </a>
            </li>

            <li class="list-group-item d-flex justify-content-between align-items-center">
              <div>
                <i class="fas fa-file-pdf mr-2 text-danger"></i>
                <strong>HC-SIG-POL-003</strong><br>
                <small class="text-muted">Política de Responsabilidad Social y Relaciones Comunitarias</small>
              </div>
              <a href="{{ asset('politica/HC-SIG-POL-003_POLITICA_DE_RESPONSABILIDAD_SOCIAL_Y_RELACIONES_COMUNITARIAS.pdf') }}" 
                 target="_blank" class="btn btn-outline-primary btn-sm">
                Ver PDF
              </a>
            </li>

          </ul>
        </div>

        {{-- ===================== --}}
        {{--   POLÍTICAS SSO       --}}
        {{-- ===================== --}}
        <div class="card mb-4 shadow-sm border-0">
          <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center" style="background-color:#f10505;>
            <span><i class="fas fa-hard-hat mr-2"></i> Políticas de Seguridad y Salud Ocupacional (SSO)</span>
            <span class="badge badge-light">4 documentos</span>
          </div>

          <ul class="list-group list-group-flush">

            <li class="list-group-item d-flex justify-content-between align-items-center">
              <div>
                <i class="fas fa-file-pdf mr-2 text-danger"></i>
                <strong>HC-SSO-POL-001</strong><br>
                <small class="text-muted">Política del Uso Responsable del Teléfono Celular en el Trabajo</small>
              </div>
              <a href="{{ asset('politica/HC-SSO-POL-001_POLITICA_DEL_USO_RESPONSABLE_DEL_TELEFONO_CELULAR_EN_EL_TRABAJO.pdf') }}" 
                 target="_blank" class="btn btn-outline-dark btn-sm">
                Ver PDF
              </a>
            </li>

            <li class="list-group-item d-flex justify-content-between align-items-center">
              <div>
                <i class="fas fa-file-pdf mr-2 text-danger"></i>
                <strong>HC-SSO-POL-002</strong><br>
                <small class="text-muted">Política de Negación al Trabajo Inseguro</small>
              </div>
              <a href="{{ asset('politica/HC-SSO-POL-002_POLITICA_DE_NEGACION_AL_TRABAJO_INSEGURO.pdf') }}" 
                 target="_blank" class="btn btn-outline-dark btn-sm">
                Ver PDF
              </a>
            </li>

            <li class="list-group-item d-flex justify-content-between align-items-center">
              <div>
                <i class="fas fa-file-pdf mr-2 text-danger"></i>
                <strong>HC-SSO-POL-003</strong><br>
                <small class="text-muted">Política de Alcohol y Drogas</small>
              </div>
              <a href="{{ asset('politica/HC-SSO-POL-003_POLITICA_DE_ALCOHOL_Y_DROGAS.pdf') }}" 
                 target="_blank" class="btn btn-outline-dark btn-sm">
                Ver PDF
              </a>
            </li>

            <li class="list-group-item d-flex justify-content-between align-items-center">
              <div>
                <i class="fas fa-file-pdf mr-2 text-danger"></i>
                <strong>HC-SSO-POL-004</strong><br>
                <small class="text-muted">Política de Fatiga y Somnolencia</small>
              </div>
              <a href="{{ asset('politica/HC-SSO-POL-004_POLITICA_DE_FATIGA_Y_SOMNOLENCIA.pdf') }}" 
                 target="_blank" class="btn btn-outline-dark btn-sm">
                Ver PDF
              </a>
            </li>

          </ul>
        </div>

        {{-- ===================== --}}
        {{--   REGLAMENTOS         --}}
        {{-- ===================== --}}
        <div class="card mb-4 shadow-sm border-0">
          <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center" style="background-color:#ffffff;>
            <span><i class="fas fa-gavel mr-2"></i> Reglamentos Internos</span>
            <span class="badge badge-light">1 documento</span>
          </div>

          <ul class="list-group list-group-flush">

            <li class="list-group-item d-flex justify-content-between align-items-center">
              <div>
                <i class="fas fa-file-pdf mr-2 text-danger"></i>
                <strong>HC-SSO-REG-001</strong><br>
                <small class="text-muted">Reglamento Interno de Seguridad y Salud en el Trabajo</small>
              </div>
              <a href="{{ asset('politica/HC-SSO-REG-001_REGLAMENTO_INTERNO_DE_SEGURIDAD_Y_SALUD_EN_EL_TRABAJO.pdf') }}" 
                 target="_blank" class="btn btn-outline-secondary btn-sm">
                Ver PDF
              </a>
            </li>

          </ul>
        </div>

      </div>
    </div>

  </div>
</section>

@endsection

