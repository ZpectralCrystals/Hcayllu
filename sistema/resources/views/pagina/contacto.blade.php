@extends('layouts.pagina')

@section('titulo', 'Contacto')
@section('js')
<script src="{{ asset('js/pagina/contacto.js?v='.config('app.version')) }}" type="text/javascript"></script>
<script src="{{ asset('js/admin.js?v='.config('app.version')) }}"></script>
<script type="text/javascript">
    $.ajaxSetup({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      }
    });
</script>
@endsection
@section('css')
<link href="{{ asset('css/admin.css?v='.config('app.version')) }}" rel="stylesheet"/>    
@endsection

@section('contenido')

<!--/ Header end -->
<div id="banner-area" class="banner-area" style="background-image:url(img/banner/banner1.jpg)">
  <div class="banner-text">
    <div class="container">
        <div class="row">
          <div class="col-lg-12">
              <div class="banner-heading">
                <h1 class="banner-title">contactanos</h1>
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb justify-content-center">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Inicio</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Contacto</li>
                  </ol>
                </nav>
              </div>
          </div><!-- Col end -->
        </div><!-- Row end -->
    </div><!-- Container end -->
  </div><!-- Banner text end -->
</div><!-- Banner area end --> 

<section id="main-container" class="main-container">
  <div class="container">

    <div class="row text-center">
      <div class="col-12">
        <h2 class="section-title">Como ubicarnos</h2>
        <h3 class="section-sub-title">Encuentre nuestra ubicación</h3>
      </div>
    </div>
    <!--/ Title row end -->

    <div class="row">
      <div class="col-md-4">
        <div class="ts-service-box-bg text-center h-100">
          <span class="ts-service-icon icon-round">
            <i class="fas fa-map-marker-alt mr-0"></i>
          </span>
          <div class="ts-service-box-content">
            <h4>Visite nuestras oficinas</h4>
            <p>{{ config('app.contact_address') }}</p>
          </div>
        </div>
      </div><!-- Col 1 end -->

      <div class="col-md-4">
        <div class="ts-service-box-bg text-center h-100">
          <span class="ts-service-icon icon-round">
            <i class="fa fa-envelope mr-0"></i>
          </span>
          <div class="ts-service-box-content">
            <h4>Email</h4>
            <p>{{ config('app.contact_email') }}</p>
          </div>
        </div>
      </div><!-- Col 2 end -->

      <div class="col-md-4">
        <div class="ts-service-box-bg text-center h-100">
          <span class="ts-service-icon icon-round">
            <i class="fa fa-phone-square mr-0"></i>
          </span>
          <div class="ts-service-box-content">
            <h4>Telefono</h4>
            <p>{{ config('app.contact_phone') }}</p>
          </div>
        </div>
      </div><!-- Col 3 end -->

    </div><!-- 1st row end -->

    <div class="gap-60"></div>
    <div class="row">
          <div class="col-lg-8">
            <div class="google-map">
                <div id="map" class="map"> 
                    <iframe src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d3869.3925445636987!2d-72.24521292490313!3d-14.112997386317598!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zMTTCsDA2JzQ2LjgiUyA3MsKwMTQnMzMuNSJX!5e0!3m2!1ses!2spe!4v1741726244072!5m2!1ses!2spe" width="100%" height="500" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>            
          </div><!-- Col end -->
          <div class="col-lg-4">
            <iframe 
                src="https://www.facebook.com/plugins/page.php?href=https%3A%2F%2Fwww.facebook.com%2Fhcaylluoficial&tabs=timeline&width=340&height=500&small_header=false&adapt_container_width=true&hide_cover=false&show_facepile=true" 
                width="340" 
                height="500" 
                style="border:none;overflow:hidden" 
                scrolling="no" 
                frameborder="0" 
                allowfullscreen="true" 
                allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share">
            </iframe>

          </div><!-- Col end -->
    </div>
    <div class="gap-40"></div>

    <div class="row">
      <div class="col-md-12">
        <h3 class="column-title">Contactanos</h3>
        <!-- contact form works with formspree.io  -->
        <!-- contact form activation doc: https://docs.themefisher.com/constra/contact-form/ -->
        <div>
          <div class="error-container"></div>
          <div class="row"  id="form_editar" >
            <div class="col-md-6">
              <div class="form-group form-required">
                <label>Nombre</label>
                <input class="form-control form-control-name" name="name" id="nombre" placeholder="" type="text" required>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group form-required">
                <label>Correo</label>
                <input class="form-control form-control-email" name="correo" id="correo" placeholder="" type="email"
                  required>
              </div>
            </div>
          </div>
          <div class="form-group form-required">
            <label>Mensaje</label>
            <textarea class="form-control form-control-message" name="mensaje" id="mensaje" placeholder="" rows="10"
              required></textarea>
          </div>
          <div class="text-right"><br>
            <button class="btn btn-primary solid blank" type="submit" onclick="enviar()">Enviar</button>
          </div>
        </div>
      </div>

    </div><!-- Content row -->

  </div><!-- Conatiner end -->
</section><!-- Main container end -->
<div id="mensaje_container"></div>


@endsection