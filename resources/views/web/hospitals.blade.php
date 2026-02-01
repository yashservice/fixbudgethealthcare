@include('layouts.web.header')
<div class="inner-header-section-area"
     style="background-image: url('{{ asset('public/web/assets/img/all-images/bg/bg9.png') }}');
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;">

  <img src="{{asset('public/web/assets/img/elements/elements28.png')}}" alt="" class="elements28">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-12">
        <div class="hero-header">
          <!-- <h1 class="text-anime-style-1">About Us</h1> -->
          <div class="space28"></div>
          <div class="space28"></div>
          <a href="#" class="bradecrumb">Home <i class="fa-solid fa-angle-right"></i>Hospital's </a>
        </div> 
      </div>
    </div>
  </div>
</div>
 
<div>
    
    <section class="py-5 bg-sec">
        <div class="container">

            <div class="row">
              <div class="col-lg-5 m-auto">
                <div
                  class="vl-blog-1-section-box heading4 text-center space-margin60"
                >
                  <h5 class="vl-section-subtitle">
                   Choose the Hospital That Fits You
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      width="13"
                      height="8"
                      viewBox="0 0 13 8"
                      fill="none"
                    >
                      <path
                        d="M0.667969 4.00033H11.049M8.00137 7.33366L11.3346 4.00033L8.0013 0.666992"
                        stroke="#02015A"
                        stroke-width="1.5"
                      />
                    </svg>
                  </h5> 
                </div>
              </div>
            </div>
            
            <!-- Actual Product List -->
            <div id="productList">
                <div class="row mt-5 gx-4">
                    @foreach ($hospitals as $hospital)
                    <div class="col-md-6 ">
                        <div class="blog-content text-start bg-white rounded p-4 mb-3 mb-md-4 doc-card">
                            <div class="row gx-5">
                                <div class="col-lg-4 col-md-5 rev-1 right-border">
                                    <div class="h-100">
                                        <div class="rev-logo p-3 rounded mb-3 border">
                                            @if($hospital->logo)
                                            <img alt="{{ $hospital->name }}" src="{{ asset('public/hospital_logo/'.$hospital->logo) }}" loading="lazy">
                                            @else
                                            <img alt="{{ $hospital->name }}" src="{{ asset('public/web/assets/img/icons/service1.svg') }}" loading="lazy">
                                            @endif
                                        </div>
                                        <div class="d-flex border p-2 rounded align-items-center justify-content-center d-none">
                                            <h4 class="rating pe-1 m-0">4.5</h4>
                                            <div class="ps-1">
                                                <div class="stars">
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star-half-stroke"></i>
                                                </div>
                                                <p class="m-0 p-14">Average Review</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-8 col-md-7 rev-2 right-border">
                                    <div class="h-100">
                                        <h4>{{ $hospital->name }}</h4>
                                        <p class="p-14">{{ $hospital->description }}</p>
                                        <a href="{{ route('web.hospital.doctors') }}?hospital_id={{ $hospital->id }}" class="vl-btn4 mt-lg-4 btn-orange">View Doctors
                                    <span>
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            width="22"
                                            height="22"
                                            viewBox="0 0 22 22"
                                            fill="none"
                                          >
                                            <path
                                              fill-rule="evenodd"
                                              clip-rule="evenodd"
                                              d="M11 0.25C5.06294 0.25 0.25 5.06294 0.25 11C0.25 16.9371 5.06294 21.75 11 21.75C16.9371 21.75 21.75 16.9371 21.75 11C21.75 5.06294 16.9371 0.25 11 0.25ZM10 7C9.5955 7 9.2309 7.24364 9.0761 7.61732C8.92134 7.99099 9.0069 8.42111 9.2929 8.70711L10.5858 10L7.29289 13.2929C6.90237 13.6834 6.90237 14.3166 7.29289 14.7071C7.68342 15.0976 8.31658 15.0976 8.70711 14.7071L12 11.4142L13.2929 12.7071C13.5789 12.9931 14.009 13.0787 14.3827 12.9239C14.7564 12.7691 15 12.4045 15 12V8C15 7.44772 14.5523 7 14 7H10Z"
                                              fill="white"
                                            /></svg
                                        ></span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
</div>
 

@include('layouts.web.footer')
