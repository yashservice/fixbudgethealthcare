<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no"
    />

    <title>Fix Budget Health Care</title>

    <meta name="description" content="Fix Budget Health Care is a service-based social initiative aimed at freeing the common people of Chhattisgarh from the troubles they face during medical treatment. This is not a company but a public welfare campaign where we help patients without charging any fees.">
    <meta name="keywords" content="Fix Budget Health Care, free healthcare support Chhattisgarh, social healthcare initiative India, patient guidance services, transparent medical treatment, no cost patient assistance, medical help for poor patients, trusted healthcare assistance, hospital cost transparency, medical guidance for families, avoid medical scams India, patient advocacy services, health support initiative, non-profit health support, hospital help Chhattisgarh">
    <link rel="canonical" href="{{url()->current()}}">

    <meta property="og:title" content="Fix Budget Health Care">
    <meta property="og:description" content="Fix Budget Health Care is a service-based social initiative aimed at freeing the common people of Chhattisgarh from the troubles they face during medical treatment. This is not a company but a public welfare campaign where we help patients without charging any fees.">
    <meta property="og:image" content="{{ asset('public/logo.jpeg') }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">

     

    <link rel="canonical" href="">
    <meta property="og:url" content="">
    <meta property="og:title" content="">
    <meta property="og:description" content="">


    <!--===== Favicon =======-->
    <link rel="shortcut icon" href="{{ asset('public/logo.jpeg') }}" type="image/x-icon" />

    <!--===== CSS LINK =======-->
    <link rel="stylesheet" href="{{ asset('public/web/assets/css/plugins/bootstrap.min.css')}}" />
    <link rel="stylesheet" href="{{ asset('public/web/assets/css/plugins/aos.css')}}" />
    <link rel="stylesheet" href="{{ asset('public/web/assets/css/plugins/fontawesome.css')}}" />
    <link rel="stylesheet" href="{{ asset('public/web/assets/css/plugins/magnific-popup.css')}}" />
    <link rel="stylesheet" href="{{ asset('public/web/assets/css/plugins/owlcarousel.min.css')}}" />
    <link rel="stylesheet" href="{{ asset('public/web/assets/css/plugins/sidebar.css')}}" />
    <link rel="stylesheet" href="{{ asset('public/web/assets/css/plugins/slick-slider.css')}}" />
    <link rel="stylesheet" href="{{ asset('public/web/assets/css/plugins/nice-select.css')}}" />
    <link rel="stylesheet" href="{{ asset('public/web/assets/css/plugins/swiper-bundle.css')}}" />
    <link rel="stylesheet" href="{{ asset('public/web/assets/css/main.css')}}" />
    <link rel="stylesheet" href="{{ asset('public/web/assets/css/custom.css')}}" />

    <!--===== JS SCRIPT LINK =======-->
    <script src="{{ asset('public/web/assets/js/plugins/jquery-3-7-1.min.js')}}"></script>
  </head>
  <body>
    <!--===== PRELOADER STARTS =======-->
    <div class="cs_preloader">
      <div class="cs_preloader_in text-center flex">
          <img src="{{ asset('public/logo.jpeg') }}" class="img-fluid" alt="Fix Budget Health Care">
      </div>  
    </div>
    <!--===== PRELOADER ENDS =======-->

    <!--===== PROGRESS STARTS=======-->
    <div class="paginacontainer">
      <div class="progress-wrap">
        <svg
          class="progress-circle svg-content"
          width="100%"
          height="100%"
          viewBox="-1 -1 102 102"
        >
          <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
        </svg>
      </div>
    </div>
    <!--===== PROGRESS ENDS=======-->
    <!-- <div id="google_translate_element"></div> -->

    <!--=====HEADER START=======-->
    <header class="homepage4-body">
      <div id="vl-header-sticky" class="vl-header-area vl-transparent-header">
        <div class="container">
          <div class="row align-items-center row-bg1">
            <div class="col-lg-2 col-md-6 col-6">
              <div class="vl-logo">
                <a href="{{ route('web.index') }}"
                  ><img src="{{ asset('public/logo.jpeg') }}" alt=""
                /></a>
              </div>
            </div>
            <div class="col-lg-7 d-none d-lg-block">
              <div class="vl-main-menu text-center">
                <nav class="vl-mobile-menu-active">
                  <ul>    

                    <li>
                      <a href="{{ route('web.index') }}"
                        >Home
                      </a> 
                    </li>
                    
                    <li>
                      <a href="{{ route('web.hospitals') }}"
                        >Our Hospitals
                      </a> 
                    </li>

                    <li>
                      <a href="{{ route('web.diagnostics') }}"
                        >Our Diagnostics
                      </a> 
                    </li> 

                    <li class="has-dropdown">
                      <a href="#"
                        >Package List
                        <span class="arrow-size"
                          ><i
                            class="fa-solid fa-angle-down d-lg-inline d-none"
                          ></i></span
                      ></a>
                      <ul class="sub-menu overflow-auto" style="max-height: 400px;">
                         @php $departments = DB::table("departments")->select("id", "name", "description")->where("is_deleted", 0)->orderBy("Name", "ASC")->get(); @endphp
                                @foreach ($departments as $department) 
                          <li>
                              <a href="{{ route('web.department.packages', [$department->id]) }}">
                                  {{ $department->name }}
                              </a>
                          </li>
                        @endforeach
                      </ul>
                    </li> 

                    <li>
                      <a href="{{ route('web.bloglist') }}"
                        >Our Blog
                      </a> 
                    </li> 
                     
                  </ul>
                </nav>
              </div>
            </div>
            <div class="col-lg-3 col-md-6 col-6">
              <div class="vl-hero-btn d-none d-lg-block text-end">
                <div class="btn-area1">
                  @if(Auth::check())
                  <a href="{{ route('logout') }}" class="vl-btn4"
                    >Logout
                  </a>
                  @else
                    <a href="{{ route('user.login') }}" class="vl-btn4">Login</a> 
                  @endif
                </div>
              </div>
              <div class="vl-header-action-item d-block d-lg-none">
                <button type="button" class="vl-offcanvas-toggle">
                  <i class="fa-solid fa-bars-staggered"></i>
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </header>
    <!--=====HEADER END =======-->

    <!--===== MOBILE HEADER STARTS =======-->
    <div class="homepage4-body">
      <div class="vl-offcanvas">
        <div class="vl-offcanvas-wrapper">
          <div
            class="vl-offcanvas-header d-flex justify-content-between align-items-center mb-90"
          >
            <div class="vl-offcanvas-logo1">
              <a href="#"
                ><img src="{{ asset('public/logo.jpeg') }}" alt=""
              /></a>
            </div>
            <div class="vl-offcanvas-close">
              <button class="vl-offcanvas-close-toggle">
                <i class="fa-solid fa-xmark"></i>
              </button>
            </div>
          </div>

          <div class="vl-offcanvas-menu d-lg-none mb-40">
            <nav></nav>
          </div>

          <div class="space20"></div>
          <div class="vl-offcanvas-info">
            <h3 class="vl-offcanvas-sm-title">Contact Us</h3>
            <div class="space20"></div>
            <span
              ><a href="#">
                <i class="fa-regular fa-envelope"></i>  </a
              ></span
            >
            <span
              ><a href="#"
                ><i class="fa-solid fa-phone"></i> </a
              ></span
            >
            <span
              ><a href="#"
                ><i class="fa-solid fa-location-dot"></i> </a
              ></span
            >
          </div>
          <div class="space20"></div>
          <div class="vl-offcanvas-social">
            <h3 class="vl-offcanvas-sm-title">Follow Us</h3>
            <div class="space20"></div>
            <a href=" "><i class="fab fa-facebook-f"></i></a>
            <a href=" "><i class="fab fa-twitter"></i></a>
            <a href=" "><i class="fab fa-linkedin-in"></i></a>
            <a href=" "><i class="fab fa-instagram"></i></a>
          </div>
        </div>
      </div>
      <div class="vl-offcanvas-overlay"></div>
    </div>
    <!--===== MOBILE HEADER STARTS =======-->