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
          <h1 class="text-anime-style-1">  {{ $department->name }} Package List</h1>
          <div class="space28"></div> 
          <a href="#" class="bradecrumb">Home >> Package List >> {{ $department->name }}</a>
        </div> 
      </div>
    </div>
  </div>
</div>
<div>
     
    <section id="reviews-list" class="py-5 bg-sec">
        <div class="container"> 

            <div class="row">
              <div class="col-lg-5 m-auto">
                <div
                  class="vl-blog-1-section-box heading4 text-center space-margin60"
                >
                  <h5 class="vl-section-subtitle">
                  Choose the Package That Fits You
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
                    <div class="table-responsive">
                        <table class="table table-striped table-hover table-bordered">
                            <tr>
                                <th>#</th>
                                <th>Package Name</th>
                                <th>Procedure Name</th>
                                <th>Fixed Amount</th>
                            </tr>
                            @php $i=1; @endphp
                            @foreach ($packages as $package)
                            <tr>
                                <td>{{ $i++ }}</td>
                                <td>{{ $package->name }}</td>
                                <td>{{ $package->description }}</td>
                                <td>{{ $package->rate }}/-</td>
                            </tr>
                            @endforeach
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div> 

@include('layouts.web.footer')
