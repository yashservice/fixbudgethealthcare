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
          <h1 class="text-anime-style-1"> {{ $hospital->name }} Hospital Doctors</h1>
          <div class="space28"></div> 
          <a href="#" class="bradecrumb">Home >> Hospitals >> {{ $hospital->name }} Hospital</a>
        </div> 
      </div>
    </div>
  </div>
</div>
 
<div>
    <section class="bg-sec">
        <div class="container">
            <br>
            <div id="productList">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-md-10">
                            <div class="card shadow rounded">
                                <div class="card-header bg-success text-white">Appointment Booking</div>
                                <div class="card-body">
                                    <form method="POST" action="{{ route('patient-bookings.store') }}">
                                        @csrf
                                        <input type="hidden" name="hospital_id" value="{{ $doctor->hospital_id }}">
                                        <input type="hidden" name="doctor_id" value="{{ $doctor->id }}">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label" for="hospital_name">Hospital Name<span> *</span></label>
                                                <input type="text" name="hospital_name" value="{{ $hospital->name }}" class="form-control" readonly>
                                                @error('hospital_name')
                                                <span class="text-danger">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label" for="appointment_fees">Appointment Fees<span> *</span></label>
                                                <input type="text" name="appointment_fees" value="{{ $doctor->appointment_fees }}" class="form-control" readonly>
                                                @error('appointment_fees')
                                                <span class="text-danger">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label" for="doctor_id">Doctor Name<span> *</span></label>
                                                <input type="text" name="doctor_name" value="{{ $doctor->name }}" class="form-control" readonly>
                                                @error('doctor_name')
                                                <span class="text-danger">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label" for="patient_name">Patient Name<span> *</span></label>
                                                <input class="form-control" type="text" value="{{ old('patient_name') }}" placeholder="Enter Patient Name" id="patient_name" name="patient_name" required>
                                                @error('patient_name')
                                                <span class="text-danger">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label" for="mobile_number">Mobile Number<span> *</span></label>
                                                <input class="form-control" type="text" value="{{ old('mobile_number') }}" oninput="this.value = this.value.replace(/[^0-9]/g, '')" placeholder="Enter 10-digit Mobile Number" id="mobile_number" name="mobile_number" maxlength="10" required>
                                                @error('mobile_number')
                                                <span class="text-danger">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label" for="contact_person_name">Contact Person Name<span> *</span></label>
                                                <input class="form-control" type="text" value="{{ old('contact_person_name') }}" placeholder="Enter Contact Person Name" id="contact_person_name" name="contact_person_name" required>
                                                @error('contact_person_name')
                                                <span class="text-danger">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label" for="contact_person_mobile_number">Contact Person Mobile Number<span> *</span></label>
                                                <input class="form-control" type="text" value="{{ old('contact_person_mobile_number') }}" placeholder="Enter Contact Person Mobile Number" maxlength="10" id="contact_person_mobile_number" oninput="this.value = this.value.replace(/[^0-9]/g, '')" placeholder="Enter 10-digit Mobile Number" name="contact_person_mobile_number" required>
                                                @error('contact_person_mobile_number')
                                                <span class="text-danger">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label" for="address">Address <span> *</span></label>
                                                <input class="form-control" type="text" value="{{ old('address') }}" placeholder="Enter Address" id="address" name="address" required>
                                                @error('address')
                                                <span class="text-danger">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>

                                            <div class="col-md-6">
                                                <label class="form-label" for="city">City<span> *</span></label>
                                                <input class="form-control" type="text" value="{{ old('city') }}" placeholder="Enter City" id="city" name="city" required>
                                                @error('city')
                                                <span class="text-danger">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label" for="country_id">Country<span> *</span></label>
                                                <select class="form-control" id="country_id" name="country_id" required>
                                                    <option value="">Select Country</option>
                                                    <option value="356">India</option>
                                                    @foreach($countries as $country)
                                                    <option value="{{ $country->id }}">{{ $country->name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('country_id')
                                                <span class="text-danger">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label" for="state_id">State<span> *</span></label>
                                                <select class="form-control" id="state_id" name="state_id" required>
                                                    <option value="">Select State</option>
                                                </select>
                                                @error('state_id')
                                                <span class="text-danger">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label" for="pin_code">Pin Code<span> *</span></label>
                                                <input class="form-control" type="text" value="{{ old('pin_code') }}" placeholder="Enter Pin Code" id="pin_code" name="pin_code" required>
                                                @error('pin_code')
                                                <span class="text-danger">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label" for="appointment_datetime">Appointment DateTime<span> *</span></label>
                                                <input class="form-control" type="datetime-local" value="{{ old('appointment_datetime') }}" placeholder="Enter Appointment DateTime" id="appointment_datetime" name="appointment_datetime" required>
                                                @error('appointment_datetime')
                                                <span class="text-danger">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>

                                            <button type="submit" class="btn btn-success w-100">Book Appointment</button>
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
 

@section('scripts')
<script>
    $('body').on('change', '#country_id', function() {
        var country_id = $(this).val();
        $('#state_id').html("<option value''>Select State</option>");
        if (country_id) {
            $.get("{{ route('get-states-by-country-id') }}?country_id=" + country_id, function(response) {
                $.each(response.states, function(key, state) {
                    $('#state_id').append('<option value="' + state.id + '">' + state.name + '</option>');
                });
            })
        }
    });
</script>
@endsection

@include('layouts.web.footer')
