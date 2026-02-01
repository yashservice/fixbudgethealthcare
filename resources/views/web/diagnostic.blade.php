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
          <a href="#" class="bradecrumb">Home <i class="fa-solid fa-angle-right"></i>Diagnostics  </a>
        </div> 
      </div>
    </div>
  </div>
</div>

<div>
   
    <section  class="py-5 bg-sec">
        <div class="container"> 
            <div class="row">
              <div class="col-lg-5 m-auto">
                <div
                  class="vl-blog-1-section-box heading4 text-center space-margin60"
                >
                  <h5 class="vl-section-subtitle">
                   Choose the Diagnostics That Fits You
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
                    <div class="col-md-6">
                        <div class="blog-content text-start bg-white rounded p-4 mb-3 mb-md-4">
                            <div class="row gx-5">
                                <div class="col-lg-4 col-md-5 rev-1 right-border">
                                    <div class="h-100">
                                        <div class="rev-logo p-3 rounded mb-3 border">
                                            <img alt="{{ $hospital->name }}" src="{{ asset('public/hospital_logo/'.$hospital->logo) }}" loading="lazy">
                                        </div>
                                        <div class="d-flex border p-2 rounded align-items-center justify-content-center">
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
                                        <a href="{{ route('web.hospital.doctors') }}?hospital_id={{ $hospital->id }}" class="btn btn-primary  mt-lg-4 btn-orange">View Doctors</a>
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
