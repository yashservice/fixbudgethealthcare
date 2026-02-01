@extends('layouts.panel.master')

@section('main_content')
<div class="container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-6">
                <h4>Create Patient Booking</h4>
            </div>
            <div class="col-6">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('home') }}">
                            <svg class="stroke-icon">
                                <use href="{{ asset('public/assets/svg/icon-sprite.svg#stroke-home') }}"></use>
                            </svg>
                        </a>
                    </li>
                    <li class="breadcrumb-item">Patient Bookings</li>
                    <li class="breadcrumb-item active">Create Patient Booking</li>
                </ol>
            </div>
        </div>
    </div>
</div>
<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header text-end">
                    <a class="btn btn-primary btn-sm" href="{{ route('patient-bookings.index') }}"><i class="fa fa-arrow-left"></i> Back</a>
                </div>
                <div class="card-body">
                    <form action="{{ route('patient-bookings.store') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="hospital_id">Hospital Name<span> *</span></label>
                                <select class="form-control" type="text" id="hospital_id" name="hospital_id" required>
                                    <option value="">Select Hospital</option>
                                    @foreach ($hospitals as $hospital)
                                    <option value="{{ $hospital->id }}">{{ $hospital->name }}</option>
                                    @endforeach
                                </select>
                                @error('hospital_id')
                                <span class="text-danger">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="package_id">Package Name<span> *</span></label>
                                <select class="form-control" id="package_id" name="package_id" required>
                                    <option value="">Select Package</option>
                                </select>
                                @error('package_id')
                                <span class="text-danger">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="doctor_id">Doctor Name<span> *</span></label>
                                <select class="form-control" id="doctor_id" name="doctor_id">
                                    <option value="">Select Doctor</option>
                                </select>
                                @error('doctor_id')
                                <span class="text-danger">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="package_amount">Package Amount<span> *</span></label>
                                <input class="form-control" type="text" value="{{ old('package_amount') }}" placeholder="Enter Package Amount" id="package_amount" name="package_amount" required readonly>
                                @error('package_amount')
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
                                <input class="form-control" type="text" value="{{ old('mobile_number') }}" placeholder="Enter Mobile Number" id="mobile_number" name="mobile_number" maxlength="10" required>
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
                                <input class="form-control" type="text" value="{{ old('contact_person_mobile_number') }}" placeholder="Enter Contact Person Mobile Number" maxlength="10" id="contact_person_mobile_number" name="contact_person_mobile_number" required>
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
                            <div class="col-12 mt-3 text-center">
                                <button type="submit" class="btn btn-primary">{{ __('Save') }}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $('body').on('change', '#hospital_id', function() {
        var hospital_id = $(this).val();
        $('#package_id').html("<option value''>Select Package</option>");
        if (hospital_id) {
            $.get("{{ route('get-packages-by-hospital-id') }}?hospital_id=" + hospital_id, function(response) {
                $.each(response.packages, function(key, package) {
                    $('#package_id').append('<option value="' + package.id + '">' + package.name + '</option>');
                });
            })
        }
    });

    $('body').on('change', '#package_id', function() {
        var package_id = $(this).val();
        $('#doctor_id').html("<option value''>Select Doctor</option>");
        $('#package_amount').val('');
        if (package_id) {
            $.get("{{ route('get-doctors-by-package-id') }}?package_id=" + package_id, function(response) {
                $.each(response.doctors, function(key, doctor) {
                    $('#doctor_id').append('<option value="' + doctor.id + '">' + doctor.name + '</option>');
                });

                $('#package_amount').val(response.package.rate);
            })
        }
    });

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