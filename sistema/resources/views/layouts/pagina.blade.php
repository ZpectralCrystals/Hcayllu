<!DOCTYPE html>
<html lang="en">
<head>

  <!-- Basic Page Needs
================================================== -->
  <meta charset="utf-8">
  <title>{{ config('app.organization') }} - @yield('titulo')</title>

  <!-- Mobile Specific Metas
================================================== -->
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="description" content="Construction Html5 Template">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <meta name=author content="Themefisher">
  <meta name=generator content="Themefisher Constra HTML Template v1.0">

  <!-- Favicon
================================================== -->
  <link rel="icon" type="image/x-icon" href="{{ asset('img/favicon.ico') }}">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <!-- CSS
================================================== -->
  <!-- Bootstrap -->
  <link href="{{ asset('lib/pagina/bootstrap/bootstrap.min.css') }}" rel="stylesheet"/>
  <!-- FontAwesome -->
  <link href="{{ asset('lib/pagina/fontawesome/css/all.min.css') }}" rel="stylesheet"/>
  <!-- Animation -->
  <link href="{{ asset('lib/pagina/animate-css/animate.css') }}" rel="stylesheet"/>
  <!-- slick Carousel -->
  <link href="{{ asset('lib/pagina/slick/slick.css') }}" rel="stylesheet"/>
  <link href="{{ asset('lib/pagina/slick/slick-theme.css') }}" rel="stylesheet"/>
  <!-- Colorbox -->
  <link href="{{ asset('lib/pagina/colorbox/colorbox.css') }}" rel="stylesheet"/>
  <!-- Template styles-->
  <link href="{{ asset('lib/pagina/css/style.css') }}" rel="stylesheet"/>

  @yield('css')

</head>
<body>
  <div class="body-inner">
    <div id="top-bar" class="top-bar">
        <div class="container">
          <div class="row">
              <div class="col-lg-8 col-md-8">
                <ul class="top-info text-center text-md-left">
                    <li><i class="fas fa-map-marker-alt"></i> <p class="info-text">{{ config('app.contact_address') }}</p>
                    </li>
                </ul>
              </div>
              <!--/ Top info end -->
  
              <div class="col-lg-4 col-md-4 top-social text-center text-md-right">
                <ul class="list-unstyled">
                    <li>
                      <a title="Facebook" href="{{ config('app.contact_facebook') }}" target="_blank">
                          <span class="social-icon"><i class="fab fa-facebook-f"></i></span>
                      </a>                     
                      <a title="WhatsApp" href="https://wa.me/{{ config('app.contact_phone') }}" target="_blank">
                          <span class="social-icon"><i class="fab fa-whatsapp"></i></span>
                      </a>   
                      <a title="Email" href="mailto:{{ config('app.contact_email') }}">
                        <span class="social-icon"><i class="fas fa-envelope"></i></span>
                      </a>                   
                    </li>
                </ul>
              </div>
              <!--/ Top social end -->
          </div>
          <!--/ Content row end -->
        </div>
        <!--/ Container end -->
    </div>
    <!--/ Topbar end -->
  <!-- Header start -->
  <header id="header" class="header-one">
    <div class="bg-white">
      <div class="container">
        <div class="logo-area">
            <div class="row align-items-center">
              <div class="logo col-lg-3 text-center text-lg-left mb-3 mb-md-5 mb-lg-0">
                  <a class="d-block" href="{{ url('/') }}">
                    <img loading="lazy" src="{{ asset('img/logo_principal.png') }}" alt="Constra">
                  </a>
              </div><!-- logo end -->
    
              <div class="col-lg-9 header-right">
                  <ul class="top-info-box">
                    <li>
                      <div class="info-box">
                        <div class="info-box-content">
                            <p class="info-box-title">Teléfono</p>
                            <p class="info-box-subtitle">{{ config('app.contact_phone') }}</p>
                        </div>
                      </div>
                    </li>
                    <li>
                      <div class="info-box">
                        <div class="info-box-content">
                            <p class="info-box-title">Email</p>
                            <p class="info-box-subtitle">{{ config('app.contact_email') }}</p>
                        </div>
                      </div>
                    </li>
                    <li class="header-get-a-quote">
                      <a class="btn btn-primary" href="{{ url('contacto') }}">Contactanos</a>
                    </li>
                  </ul><!-- Ul end -->
              </div><!-- header right end -->
            </div><!-- logo area end -->
    
        </div><!-- Row end -->
      </div><!-- Container end -->
    </div>

    <div class="site-navigation">
      <div class="container">
          <div class="row">
            <div class="col-lg-12">
                <nav class="navbar navbar-expand-lg navbar-dark p-0">
                  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target=".navbar-collapse" aria-controls="navbar-collapse" aria-expanded="false" aria-label="Toggle navigation">
                      <span class="navbar-toggler-icon"></span>
                  </button>                
                  <div id="navbar-collapse" class="collapse navbar-collapse">
                      <ul class="nav navbar-nav mr-auto">
                        <li class="nav-item  {{ (request()->is('/')) ? 'active' : '' }}" active><a class="nav-link" href="{{url('/')}}">Inicio</a></li>
                        <li class="nav-item  {{ (request()->is('nosotros*')) ? 'active' : '' }}"><a class="nav-link" href="{{url('nosotros')}}">Nosotros</a></li>
                        <li class="nav-item  {{ (request()->is('politicas*')) ? 'active' : '' }}"><a class="nav-link" href="{{url('politicas')}}">Politicas</a></li>  
                        <li class="nav-item  {{ (request()->is('servicios*')) ? 'active' : '' }}"><a class="nav-link" href="{{url('servicios')}}">Servicios</a></li>       
                        <li class="nav-item  {{ (request()->is('contacto*')) ? 'active' : '' }}"><a class="nav-link" href="{{url('contacto')}}">Contacto</a></li>
                      </ul>
                  </div>
                </nav>
            </div>
            <!--/ Col end -->
          </div>
          <!--/ Row end -->        
      </div>
      <!--/ Container end -->
    </div>
    <!--/ Navigation end -->
  </header>
  <!--/ Header end -->
  @yield('contenido')

  <footer id="footer" class="footer bg-overlay">
    <div class="footer-main">
      <div class="container">
        <div class="row justify-content-between">
          <div class="col-lg-4 col-md-6 footer-widget footer-about">
            <h3 class="widget-title">Sobre nosotros</h3>
            <img loading="lazy" width="200px" class="footer-logo" src="{{url('/img/logo_principal_alt.png')}}" alt="Constra">
            <p>HC AYLLU es una empresa líder en ingeniería y construcción, especializada en brindar soluciones integrales y sostenibles para proyectos de alta complejidad.</p>
            <div class="footer-social">
              <ul>
                <li><a href="{{ config('app.contact_facebook') }}" target="_blank" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a></li>
                <li><a href="https://wa.me/{{ config('app.contact_phone') }}" target="_blank" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a></li>
                <li><a href="mailto:{{ config('app.contact_email') }}" aria-label="Email"><i class="fas fa-envelope"></i></a></li>
              </ul>
            </div><!-- Footer social end -->
          </div><!-- Col end -->

          <div class="col-lg-4 col-md-6 footer-widget mt-5 mt-md-0">
            <h3 class="widget-title">Enlaces de interés</h3>
            <ul class="list-arrow">
              <li><a href="{{ url('admin') }}">Panel Administrador</a></li>              
              <li><a href="{{ asset('apk/hcaylluapp-2025.apk') }}" download="HCAylluApp.apk">Aplicación móvil</a></li>   
              <li><a href="https://forms.gle/EmygSdE8rgM5Bnve6" target="_blank"> Canal de sugerencias y reclamos</a></li>
            </ul>
          </div><!-- Col end -->

          <div class="col-lg-3 col-md-6 mt-5 mt-lg-0 footer-widget">
            <h3 class="widget-title">Servicios</h3>
            <ul class="list-arrow">
              <li><a href="{{url('servicios')}}">Movimiento de tierra</a></li>
              <li><a href="{{url('servicios')}}">Obras civiles</a></li>
              <li><a href="{{url('servicios')}}">Alquiler de equipos</a></li>
              <li><a href="{{url('servicios')}}">Transporte de materiales y equipos</a></li>
              <li><a href="{{url('servicios')}}">Excavaciones</a></li>
            </ul>
          </div><!-- Col end -->
        </div><!-- Row end -->
      </div><!-- Container end -->
    </div><!-- Footer main end -->

    <div class="copyright">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-md-6">
            <div class="copyright-info">
              <span>Copyright &copy; <script>
                  document.write(new Date().getFullYear())
                </script>, {{ config("app.organization") }}</span>
            </div>
          </div>

          <div class="col-md-6">
            <div class="footer-menu text-center text-md-right">
              <ul class="list-unstyled mb-0">
                <li><a href="{{url('/')}}">Inicio</a></li>
                <li><a href="{{url('nosotros')}}">Nosotros</a></li>
                <li><a href="{{url('politicas')}}">Politicas</a></li>
                <li><a href="{{url('servicios')}}">Servicios</a></li>
                <li><a href="{{url('contacto')}}">Contactanos</a></li>
              </ul>
            </div>
          </div>
        </div><!-- Row end -->

        <div id="back-to-top" data-spy="affix" data-offset-top="10" class="back-to-top position-fixed">
          <button class="btn btn-primary" title="Back to Top">
            <i class="fa fa-angle-double-up"></i>
          </button>
        </div>

      </div><!-- Container end -->
    </div><!-- Copyright end -->
  </footer><!-- Footer end -->


  <!-- Javascript Files
  ================================================== -->

  <!-- initialize jQuery Library -->
  <script src="{{ asset('lib/pagina/jQuery/jquery.min.js?v='.config('app.version')) }}"></script>
  <!-- Bootstrap jQuery -->
  <script src="{{ asset('lib/pagina/bootstrap/bootstrap.min.js?v='.config('app.version')) }}"></script>
  <!-- Slick Carousel -->
  <script src="{{ asset('lib/pagina/slick/slick.min.js?v='.config('app.version')) }}"></script>
  <script src="{{ asset('lib/pagina/slick/slick-animation.min.js?v='.config('app.version')) }}"></script>
  <!-- Color box -->
  <script src="{{ asset('lib/pagina/colorbox/jquery.colorbox.js?v='.config('app.version')) }}"></script>
  <!-- shuffle -->
  <script src="{{ asset('lib/pagina/shuffle/shuffle.min.js?v='.config('app.version')) }}"></script>


  <!-- Google Map API Key-->
  <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCcABaamniA6OL5YvYSpB3pFMNrXwXnLwU" defer></script>
  <!-- Google Map Plugin-->
  <script src="{{ asset('lib/pagina/google-map/map.js?v='.config('app.version')) }}"></script>

  <!-- Template custom -->
  <script src="{{ asset('lib/pagina/js/script.js?v='.config('app.version')) }}"></script>
  @yield('js')   

  </div><!-- Body inner end -->
  </body>

</html>
