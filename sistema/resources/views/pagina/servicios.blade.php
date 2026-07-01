@extends('layouts.pagina')

@section('titulo', 'Servicios')

@section('contenido')

<!--/ Header end -->
<div id="banner-area" class="banner-area" style="background-image:url(img/banner/banner1.jpg)">
  <div class="banner-text">
    <div class="container">
        <div class="row">
          <div class="col-lg-12">
              <div class="banner-heading">
                <h1 class="banner-title">servicios</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center">
                      <li class="breadcrumb-item"><a href="{{ url('/') }}">Inicio</a></li>
                      <li class="breadcrumb-item active" aria-current="page">Servicios</li>
                    </ol>
                </nav>
              </div>
          </div><!-- Col end -->
        </div><!-- Row end -->
    </div><!-- Container end -->
  </div><!-- Banner text end -->
</div><!-- Banner area end --> 

<section id="main-container" class="main-container pb-2">
  <div class="container">
    <div class="row">

      <div class="col-lg-4 col-md-6 mb-5">
        <div class="ts-service-box">
            <div class="ts-service-image-wrapper">
              <img loading="lazy" class="w-100" src="{{ asset('img/movimiento.jpg') }}" alt="service-image">
            </div>
            <div class="d-flex">
              <div class="ts-service-box-img">
                  <img loading="lazy" src="{{ asset('img/icon-image/movimiento.png') }}" alt="service-icon">
              </div>
              <div class="ts-service-info">
                  <h3 class="service-box-title"><a href="service-single.html">Movimiento de tierra</a></h3>
                  <p style="text-align: justify;">Ejecutamos proyectos de movimiento de tierras a gran escala utilizando maquinaria de última generación y tecnología de control topográfico avanzado, garantizando la máxima precisión y eficiencia en cada operación</p>
              </div>
            </div>
        </div><!-- Service1 end -->
      </div><!-- Col 1 end -->

      <div class="col-lg-4 col-md-6 mb-5">
        <div class="ts-service-box">
            <div class="ts-service-image-wrapper">
              <img loading="lazy" class="w-100" src="{{ asset('img/obras.jpg') }}" alt="service-image">
            </div>
            <div class="d-flex">
              <div class="ts-service-box-img">
                  <img loading="lazy" src="{{ asset('img/icon-image/service-icon2.png') }}" alt="service-icon">
              </div>
              <div class="ts-service-info">
                  <h3 class="service-box-title"><a>Obras civiles</a></h3>
                  <p style="text-align: justify;">Desarrollamos proyectos de infraestructura civil con los más altos estándares de calidad y seguridad, adaptando nuestras soluciones a los requerimientos específicos de cada cliente en el sector minero e industrial</p>
              </div>
            </div>
        </div><!-- Service2 end -->
      </div><!-- Col 2 end -->

      <div class="col-lg-4 col-md-6 mb-5">
        <div class="ts-service-box">
            <div class="ts-service-image-wrapper">
              <img loading="lazy" class="w-100" src="{{ asset('img/alquiler.jpg') }}" alt="service-image">
            </div>
            <div class="d-flex">
              <div class="ts-service-box-img">
                  <img loading="lazy" src="{{ asset('img/icon-image/alquiler.png') }}" alt="service-icon">
              </div>
              <div class="ts-service-info">
                  <h3 class="service-box-title"><a>Alquiler de equipos</a></h3>
                  <p style="text-align: justify;">Disponemos de una moderna flota de equipos de línea blanca y amarilla, todos con mantenimiento preventivo y soporte técnico permanente, garantizando su óptimo funcionamiento y disponibilidad para cualquier proyecto de construcción.</p>
              </div>
            </div>
        </div><!-- Service3 end -->
      </div><!-- Col 3 end -->

      <div class="col-lg-4 col-md-6 mb-5">
        <div class="ts-service-box">
            <div class="ts-service-image-wrapper">
              <img loading="lazy" class="w-100" src="{{ asset('img/transporte.jpg') }}" alt="service-image">
            </div>
            <div class="d-flex">
              <div class="ts-service-box-img">
                  <img loading="lazy" src="{{ asset('img/icon-image/service-icon5.png') }}" alt="service-icon">
              </div>
              <div class="ts-service-info">
                  <h3 class="service-box-title"><a>Transporte de materiales y equipos</a></h3>
                  <p style="text-align: justify;">Brindamos soluciones integrales de transporte con una flota moderna y personal altamente capacitado, especializándonos en el traslado seguro de maquinaria pesada y materiales de construcción para el sector minero.</p>
              </div>
            </div>
        </div><!-- Service1 end -->
      </div><!-- Col 4 end -->

      <div class="col-lg-4 col-md-6 mb-5">
        <div class="ts-service-box">
            <div class="ts-service-image-wrapper">
              <img loading="lazy" class="w-100" src="{{ asset('img/excavaciones.jpg') }}" alt="service-image">
            </div>
            <div class="d-flex">
              <div class="ts-service-box-img">
                  <img loading="lazy" src="{{ asset('img/icon-image/tierra.png') }}" alt="service-icon">
              </div>
              <div class="ts-service-info">
                  <h3 class="service-box-title"><a>Excavaciones</a></h3>
                  <p style="text-align: justify;">Contamos con la experiencia y el equipamiento necesario para realizar excavaciones de todo tipo y envergadura, asegurando la estabilidad y seguridad en cada proyecto mediante técnicas avanzadas y personal altamente calificado.</p>
              </div>
            </div>
        </div><!-- Service2 end -->
      </div><!-- Col 5 end -->

    </div><!-- Main row end -->
  </div><!-- Conatiner end -->
</section><!-- Main container end -->

@endsection