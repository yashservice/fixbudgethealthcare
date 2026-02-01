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
          <a href="#" class="bradecrumb">Home <i class="fa-solid fa-angle-right"></i>Login </a>
        </div> 
      </div>
    </div>
  </div>
</div>

<div class="contact-inner-section-area mt-3">
    <section >
        <div class="container">
            <br>
            <div id="productList">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-md-5">
                            <div class="card shadow rounded">
                                <div class="card-header bg-info text-white">Login</div>

                                <div class="card-body">
                                    <form method="POST" action="{{ url('/user/login') }}">
                                        @csrf

                                        <div class="mb-3">
                                            <label>Mobile Number</label>
                                            <input type="text" name="mobile_number" oninput="this.value = this.value.replace(/[^0-9]/g, '')" placeholder="Enter 10-digit Mobile Number" value="{{ old('mobile_number') }}" class="form-control" maxlength="10" required>
                                            @error('mobile_number') <div class="text-danger small">{{ $message }}</div> @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label>Password</label>
                                            <input type="password" name="password" placeholder="Enter Password" class="form-control" maxlength="20" required>
                                            @error('password') <div class="text-danger small">{{ $message }}</div> @enderror
                                        </div>

                                        <button type="submit" class="btn btn-info w-100 ">Login</button>

                                        <div class="mt-3 text-center">
                                            <a href="{{URL('/user/register')}}">Don't have an account? Register here</a>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <br>
        </div>
    </section>
</div>
 
@include('layouts.web.footer')
