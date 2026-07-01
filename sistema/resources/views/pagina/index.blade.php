@extends('layouts.pagina')

@section('titulo', 'Ingeniería y Construcción S.A.')

@section('contenido')

<div class="banner-carousel banner-carousel-1 mb-0">
  <div class="banner-carousel-item" style="background-image:url(img/slider-main/bg1.jpg)">
    <div class="slider-content">
      <div class="container h-100">
        <div class="row align-items-center h-100">
          <div class="col-md-12 text-center">
            <h2 class="slide-title" data-animation-in="slideInLeft">Proyectos</h2>
            <h3 class="slide-sub-title" data-animation-in="slideInRight">Construcción de Obras Civiles de Estaciones de Bombeo N°01 Y 02</h3>
            <p data-animation-in="slideInLeft" data-duration-in="1.2">
              <a href="{{ url('servicios') }}" class="slider btn btn-primary">Servicios</a>
              <a href="{{ url('contacto') }}" class="slider btn btn-primary border">Contáctanos</a>
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="banner-carousel-item" style="background-image:url(img/slider-main/bg2.jpg)">
    <div class="slider-content text-left">
      <div class="container h-100">
        <div class="row align-items-center h-100">
          <div class="col-md-12">
            <h2 class="slide-title-box" data-animation-in="slideInDown">Servicios</h2>
            <h3 class="slide-title" data-animation-in="fadeIn">Cuando el servicio importa</h3>
            <h3 class="slide-sub-title" data-animation-in="slideInLeft">Tu elección es sencilla</h3>
            <p data-animation-in="slideInRight">
              <a href="{{ url('servicios') }}" class="slider btn btn-primary border">Nuestros Servicios</a>
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="banner-carousel-item" style="background-image:url(img/slider-main/bg3.jpg)">
    <div class="slider-content text-right">
      <div class="container h-100">
        <div class="row align-items-center h-100">
          <div class="col-md-12">
            <h2 class="slide-title" data-animation-in="slideInDown">Nuestro personal</h2>
            <h3 class="slide-sub-title" data-animation-in="fadeIn">Nosotros creemos en la sostenibilidad</h3>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<section class="call-to-action-box no-padding">
  <div class="container">
    <div class="action-style-box">
      <div class="row align-items-center">
        <div class="col-md-8 text-center text-md-left">
          <div class="call-to-action-text">
            <h3 class="action-title">Todo lo que necesitas</h3>
          </div>
        </div>
        <div class="col-md-4 text-center text-md-right mt-3 mt-md-0">
          <div class="call-to-action-btn">
            <a class="btn btn-dark" href="{{ url('contacto') }}">Contáctanos</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section id="ts-features" class="ts-features">
  <div class="container">
    <div class="row">
      {{-- Columna izquierda: Sobre nosotros + Misión y Visión --}}
      <div class="col-lg-6">
        <div class="ts-intro">
          <h2 class="into-title">Sobre nosotros</h2>
          <h3 class="into-sub-title">HC AYLLU</h3>
          <p>
            Es una empresa líder en ingeniería y construcción, especializada en brindar soluciones integrales y
            sostenibles para proyectos de alta complejidad. Nos dedicamos a promover el desarrollo de infraestructuras
            innovadoras y eficientes, contribuyendo al crecimiento de la industria minera y otros sectores clave en el Perú.
          </p>
        </div>

        <div class="gap-20"></div>

        <div class="row">
          <div class="col-md-6">
            <div class="ts-service-box">
              <span class="ts-service-icon">
                <i class="fas fa-trophy"></i>
              </span>
              <div class="ts-service-box-content">
                <h3 class="service-box-title">Comprometidos con la Calidad</h3>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="ts-service-box">
              <span class="ts-service-icon">
                <i class="fas fa-sliders-h"></i>
              </span>
              <div class="ts-service-box-content">
                <h3 class="service-box-title">Construyendo Confianza</h3>
              </div>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-md-6">
            <div class="ts-service-box">
              <span class="ts-service-icon">
                <i class="fas fa-thumbs-up"></i>
              </span>
              <div class="ts-service-box-content">
                <h3 class="service-box-title">Impulsados por la Innovación</h3>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="ts-service-box">
              <span class="ts-service-icon">
                <i class="fas fa-users"></i>
              </span>
              <div class="ts-service-box-content">
                <h3 class="service-box-title">Excelencia en Cada Paso</h3>
              </div>
            </div>
          </div>
        </div>

        {{-- Acordeón Misión y Visión (fuera de "Nuestros valores") --}}
        <div class="accordion accordion-group mt-4" id="mv-accordion">
          <div class="card">
            <div class="card-header p-0 bg-transparent" id="headingMision">
              <h2 class="mb-0">
                <button class="btn btn-block text-left" type="button" data-toggle="collapse"
                        data-target="#collapseMision" aria-expanded="true" aria-controls="collapseMision">
                  Misión
                </button>
              </h2>
            </div>
            <div id="collapseMision" class="collapse show" aria-labelledby="headingMision" data-parent="#mv-accordion">
              <div class="card-body">
                Somos una empresa de ingeniería y construcción comprometida con la calidad, la seguridad y el cuidado
                del medio ambiente, generando valor compartido para nuestros clientes, colaboradores y comunidades.
              </div>
            </div>
          </div>

          <div class="card">
            <div class="card-header p-0 bg-transparent" id="headingVision">
              <h2 class="mb-0">
                <button class="btn btn-block text-left collapsed" type="button" data-toggle="collapse"
                        data-target="#collapseVision" aria-expanded="false" aria-controls="collapseVision">
                  Visión
                </button>
              </h2>
            </div>
            <div id="collapseVision" class="collapse" aria-labelledby="headingVision" data-parent="#mv-accordion">
              <div class="card-body">
                Ser líderes reconocidos en el sector de ingeniería y construcción por la excelencia operativa, la
                innovación y el compromiso con el desarrollo sostenible a nivel nacional.
              </div>
            </div>
          </div>
        </div>
      </div>

      {{-- Columna derecha: solo Nuestros valores --}}
      <div class="col-lg-6 mt-4 mt-lg-0">
        <h3 class="into-sub-title">Nuestros valores</h3>
        <p>
          Nos esforzamos por ofrecer servicios de la más alta calidad, superando las expectativas de nuestros clientes
          en cada proyecto.
        </p>

        <div class="accordion accordion-group" id="our-values-accordion">
          <div class="card">
            <div class="card-header p-0 bg-transparent" id="headingSeguridad">
              <h2 class="mb-0">
                <button class="btn btn-block text-left" type="button" data-toggle="collapse"
                        data-target="#collapseSeguridad" aria-expanded="true" aria-controls="collapseSeguridad">
                  Seguridad
                </button>
              </h2>
            </div>
            <div id="collapseSeguridad" class="collapse" aria-labelledby="headingSeguridad" data-parent="#our-values-accordion">
              <div class="card-body">
                Nos preocupamos por el bienestar de nuestros colaboradores, promoviendo un ambiente laboral seguro y
                saludable. Implementamos estrictos protocolos de seguridad en cada operación, capacitaciones constantes
                y un enfoque preventivo para minimizar riesgos laborales. Asimismo, brindamos atención médica a nuestros
                trabajadores para garantizar su salud y bienestar.
              </div>
            </div>
          </div>

          <div class="card">
            <div class="card-header p-0 bg-transparent" id="headingTrabajoEquipo">
              <h2 class="mb-0">
                <button class="btn btn-block text-left collapsed" type="button" data-toggle="collapse"
                        data-target="#collapseTrabajoEquipo" aria-expanded="false" aria-controls="collapseTrabajoEquipo">
                  Trabajo en Equipo
                </button>
              </h2>
            </div>
            <div id="collapseTrabajoEquipo" class="collapse" aria-labelledby="headingTrabajoEquipo" data-parent="#our-values-accordion">
              <div class="card-body">
                Creemos en la colaboración como clave del éxito. Juntos, combinamos nuestras fortalezas para lograr
                resultados extraordinarios.
              </div>
            </div>
          </div>

          <div class="card">
            <div class="card-header p-0 bg-transparent" id="headingIntegridad">
              <h2 class="mb-0">
                <button class="btn btn-block text-left collapsed" type="button" data-toggle="collapse"
                        data-target="#collapseIntegridad" aria-expanded="false" aria-controls="collapseIntegridad">
                  Integridad
                </button>
              </h2>
            </div>
            <div id="collapseIntegridad" class="collapse" aria-labelledby="headingIntegridad" data-parent="#our-values-accordion">
              <div class="card-body">
                Actuamos con honestidad y transparencia en todas nuestras relaciones, construyendo confianza a largo
                plazo con clientes, socios y colaboradores.
              </div>
            </div>
          </div>

          <div class="card">
            <div class="card-header p-0 bg-transparent" id="headingInnovacion">
              <h2 class="mb-0">
                <button class="btn btn-block text-left collapsed" type="button" data-toggle="collapse"
                        data-target="#collapseInnovacion" aria-expanded="false" aria-controls="collapseInnovacion">
                  Innovación
                </button>
              </h2>
            </div>
            <div id="collapseInnovacion" class="collapse" aria-labelledby="headingInnovacion" data-parent="#our-values-accordion">
              <div class="card-body">
                Promovemos la mejora continua en cada uno de nuestros procesos. Impulsamos soluciones creativas y el uso
                de tecnologías modernas para optimizar tiempos, recursos y resultados. Nos adaptamos a los cambios del
                sector y buscamos constantemente nuevas formas de generar valor para nuestros clientes y la comunidad.
              </div>
            </div>
          </div>

          <div class="card">
            <div class="card-header p-0 bg-transparent" id="headingCompromiso">
              <h2 class="mb-0">
                <button class="btn btn-block text-left collapsed" type="button" data-toggle="collapse"
                        data-target="#collapseCompromiso" aria-expanded="false" aria-controls="collapseCompromiso">
                  Compromiso
                </button>
              </h2>
            </div>
            <div id="collapseCompromiso" class="collapse" aria-labelledby="headingCompromiso" data-parent="#our-values-accordion">
              <div class="card-body">
                Asumimos cada proyecto con responsabilidad, dedicación y respeto hacia nuestros clientes, colaboradores
                y comunidades. Cumplimos con nuestros objetivos y estándares de calidad, honrando nuestros acuerdos y
                trabajando con disciplina para asegurar resultados confiables y sostenibles.
              </div>
            </div>
          </div>
        </div>
        {{-- /Accordion valores --}}
      </div>
    </div>
  </div>
</section>

<section id="facts" class="facts-area dark-bg">
  <div class="container">
    <div class="facts-wrapper">
      <div class="row">
        <div class="col-md-3 col-sm-6 ts-facts">
          <div class="ts-facts-img">
            <img loading="lazy" src="img/icon-image/fact1.png" alt="facts-img">
          </div>
          <div class="ts-facts-content">
            <h2 class="ts-facts-num"><span class="counterUp" data-count="5">0</span></h2>
            <h3 class="ts-facts-title">Proyectos en proceso</h3>
          </div>
        </div>

        <div class="col-md-3 col-sm-6 ts-facts mt-5 mt-sm-0">
          <div class="ts-facts-img">
            <img loading="lazy" src="img/icon-image/fact2.png" alt="facts-img">
          </div>
          <div class="ts-facts-content">
            <h2 class="ts-facts-num"><span class="counterUp" data-count="300">0</span></h2>
            <h3 class="ts-facts-title">Empleados</h3>
          </div>
        </div>

        <div class="col-md-3 col-sm-6 ts-facts mt-5 mt-md-0">
          <div class="ts-facts-img">
            <img loading="lazy" src="img/icon-image/fact3.png" alt="facts-img">
          </div>
          <div class="ts-facts-content">
            <h2 class="ts-facts-num"><span class="counterUp" data-count="83919">0</span></h2>
            <h3 class="ts-facts-title">Horas de trabajo</h3>
          </div>
        </div>

        <div class="col-md-3 col-sm-6 ts-facts mt-5 mt-md-0">
          <div class="ts-facts-img">
            <img loading="lazy" src="img/icon-image/fact4.png" alt="facts-img">
          </div>
          <div class="ts-facts-content">
            <h2 class="ts-facts-num"><span class="counterUp" data-count="5">0</span></h2>
            <h3 class="ts-facts-title">Localidades</h3>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section id="ts-service-area" class="ts-service-area pb-0">
  <div class="container">
    <div class="row text-center">
      <div class="col-12">
        <h2 class="section-title">Nos especializamos en</h2>
        <h3 class="section-sub-title">Nuestros servicios</h3>
      </div>
    </div>

    <div class="row">
      <div class="col-lg-4">
        <div class="ts-service-box d-flex">
          <div class="ts-service-box-img">
            <img loading="lazy" src="{{ asset('img/icon-image/movimiento.png') }}" alt="service-icon">
          </div>
          <div class="ts-service-box-info">
            <h3 class="service-box-title"><a>Movimiento de tierra</a></h3>
            <p>Ejecutamos proyectos de movimiento de tierras a gran escala utilizando..</p>
          </div>
        </div>

        <div class="ts-service-box d-flex">
          <div class="ts-service-box-img">
            <img loading="lazy" src="{{ asset('img/icon-image/service-icon2.png') }}" alt="service-icon">
          </div>
          <div class="ts-service-box-info">
            <h3 class="service-box-title"><a>Obras civiles</a></h3>
            <p>Desarrollamos proyectos de infraestructura civil con los más altos estándares...</p>
          </div>
        </div>

        <div class="ts-service-box d-flex">
          <div class="ts-service-box-img">
            <img loading="lazy" src="{{ asset('img/icon-image/alquiler.png') }}" alt="service-icon">
          </div>
          <div class="ts-service-box-info">
            <h3 class="service-box-title"><a>Alquiler de equipos</a></h3>
            <p>Disponemos de una moderna flota de equipos de línea blanca y amarilla...</p>
          </div>
        </div>
      </div>

      <div class="col-lg-4 text-center">
        <img loading="lazy" class="img-fluid" src="{{ asset('img/services/service-center.jpg') }}" alt="service-avater-image">
      </div>

      <div class="col-lg-4 mt-5 mt-lg-0 mb-4 mb-lg-0">
        <div class="ts-service-box d-flex">
          <div class="ts-service-box-img">
            <img loading="lazy" src="{{ asset('img/icon-image/service-icon5.png') }}" alt="service-icon">
          </div>
          <div class="ts-service-box-info">
            <h3 class="service-box-title"><a>Transporte de materiales y equipos</a></h3>
            <p>Brindamos soluciones integrales de transporte con una flota moderna...</p>
          </div>
        </div>

        <div class="ts-service-box d-flex">
          <div class="ts-service-box-img">
            <img loading="lazy" src="{{ asset('img/icon-image/tierra.png') }}" alt="service-icon">
          </div>
          <div class="ts-service-box-info">
            <h3 class="service-box-title"><a>Excavaciones</a></h3>
            <p>Contamos con la experiencia y el equipamiento necesario para realizar excavaciones...</p>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>

<section class="subscribe no-padding">
  <div class="container">
    <div class="row">
      <div class="col-lg-4">
        <div class="subscribe-call-to-acton">
          <h3>Teléfono</h3>
          <h4>{{ config('app.contact_phone') }}</h4>
        </div>
      </div>

      <div class="col-lg-8">
        <div class="ts-newsletter row align-items-center">
        </div>
      </div>
    </div>
  </div>
</section>

<section id="news" class="news">
  <div class="container">
    <div class="row text-center">
      <div class="col-12">
        <h2 class="section-title">Trabajo de Excelencia</h2>
        <h3 class="section-sub-title">Proyectos destacados</h3>
      </div>
    </div>

    <div class="row">
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="latest-post">
          <div class="latest-post-media">
            <a class="latest-post-img">
              <img loading="lazy" class="img-fluid" src="{{ asset('img/proyecto1.jpg') }}" alt="img">
            </a>
          </div>
          <div class="post-body">
            <h4 class="post-title">
              <a class="d-inline-block">Construcción de Obras Civiles de Estaciones de Bombeo N°01 Y 02</a>
            </h4>
            <div class="latest-post-meta">
              <span class="post-item-date">
                <i class="fa fa-clock-o"></i>
              </span>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-4 col-md-6 mb-4">
        <div class="latest-post">
          <div class="latest-post-media">
            <a class="latest-post-img">
              <img loading="lazy" class="img-fluid" src="{{ asset('img/proyecto2.jpg') }}" alt="img">
            </a>
          </div>
          <div class="post-body">
            <h4 class="post-title">
              <a class="d-inline-block">Sistema de Sub Drenajes</a>
            </h4>
            <div class="latest-post-meta">
              <span class="post-item-date">
                <i class="fa fa-clock-o"></i>
              </span>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-4 col-md-6 mb-4">
        <div class="latest-post">
          <div class="latest-post-media">
            <a class="latest-post-img">
              <img loading="lazy" class="img-fluid" src="{{ asset('img/proyecto3.jpg') }}" alt="img">
            </a>
          </div>
          <div class="post-body">
            <h4 class="post-title">
              <a class="d-inline-block">Plataformas</a>
            </h4>
            <div class="latest-post-meta">
              <span class="post-item-date">
                <i class="fa fa-clock-o"></i>
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>

@endsection
