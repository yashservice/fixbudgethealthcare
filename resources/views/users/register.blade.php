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
          <a href="#" class="bradecrumb">Home <i class="fa-solid fa-angle-right"></i>Register </a>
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
                <div class="row gx-4">
                    <div class="row justify-content-center">
                        <div class="col-md-6">
                            <div class="card shadow rounded">
                                <div class="card-header bg-primary text-white">Register</div>

                                <div class="card-body">
                                    <form method="POST" action="{{ URL('/user/register')}}">
                                        @csrf

                                        <div class="mb-3">
                                            <label>Name</label>
                                            <input type="text" name="name" value="{{ old('name') }}" placeholder="Enter Name" class="form-control" maxlength="50" required>
                                            @error('name') <div class="text-danger small">{{ $message }}</div> @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label>Mobile Number</label>
                                            <input type="text" name="mobile_number" value="{{ old('mobile_number') }}" placeholder="Enter 10-digit Mobile Number" class="form-control" oninput="this.value = this.value.replace(/[^0-9]/g, '')" placeholder="Enter 10-digit Mobile Number" maxlength="10" required>
                                            @error('mobile_number') <div class="text-danger small">{{ $message }}</div> @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label>Password</label>
                                            <input type="password" name="password" placeholder="Enter Password" maxlength="20" class="form-control" required>
                                            @error('password') <div class="text-danger small">{{ $message }}</div> @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label>Confirm Password</label>
                                            <input type="password" name="password_confirmation" placeholder="Enter Confirm Password" maxlength="20" class="form-control" required>
                                        </div>

                                        <button type="submit" class="btn btn-primary w-100">Register</button>

                                        <div class="mt-3 text-center">
                                            <a href="{{ URL('/user/login')}}">Already registered? Login here</a>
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