@extends('layouts.panel.master')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('public/assets/css/vendors/quill.snow.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('public/assets/css/vendors/select2.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('public/assets/css/vendors/dropzone.css') }}">
@endsection

@section('main_content')
<div class="container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-6">
                <h4>Create Hospital</h4>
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
                    <li class="breadcrumb-item">Hospitals</li>
                    <li class="breadcrumb-item active">Create Hospital</li>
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
                    <a class="btn btn-primary btn-sm" href="{{ route('hospitals.index') }}"><i class="fa fa-arrow-left"></i> Back</a>
                </div>
                <div class="card-body">
                    <form action="{{ route('hospitals.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label" for="type">Type<span> *</span></label>
                                <select class="form-control" id="type" name="type" required>
                                    <option>Hospital</option>
                                    <option>Diagnostic</option>
                                </select>
                                @error('type')
                                <span class="text-danger">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="name"><span class="showtype">Hospital</span> Name<span> *</span></label>
                                <input class="form-control" type="text" value="{{ old('name') }}" placeholder="Enter Name" id="name" name="name" required>
                                @error('name')
                                <span class="text-danger">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="registration_number">Registration Number<span> *</span></label>
                                <input class="form-control" type="text" value="{{ old('registration_number') }}" placeholder="Enter Registration Number" id="registration_number" name="registration_number" required>
                                @error('registration_number')
                                <span class="text-danger">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="email">Email <small>(using panel access)</small><span> *</span></label>
                                <input class="form-control" type="email" value="{{ old('email') }}" placeholder="Enter Email" id="email" name="email" required>
                                @error('email')
                                <span class="text-danger">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="mobile_number">Mobile Number<span> *</span></label>
                                <input class="form-control" type="text" value="{{ old('mobile_number') }}" placeholder="(xxx)xxx-xxxx" id="mobile_number" name="mobile_number" required>
                                @error('mobile_number')
                                <span class="text-danger">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="contact_person">Contact Person<span> *</span></label>
                                <input class="form-control" type="text" value="{{ old('contact_person') }}" placeholder="Enter Contact Person" id="contact_person" name="contact_person" required>
                                @error('contact_person')
                                <span class="text-danger">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="contact_person_number">Contact Person Number<span> *</span></label>
                                <input class="form-control" type="text" value="{{ old('contact_person_number') }}" placeholder="(xxx)xxx-xxxx" id="contact_person_number" name="contact_person_number" required>
                                @error('contact_person_number')
                                <span class="text-danger">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="address">Address <span> *</span></label>
                                <input class="form-control" type="text" value="{{ old('address') }}" placeholder="Enter Address 1" id="address" name="address" required>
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
                                <label class="form-label" for="state">State<span> *</span></label>
                                <select class="form-control" id="state" name="state" required>
                                    <option value="">Select State</option>
                                    @foreach($states as $state)
                                    <option value="{{ $state->name }}" @if(old('state')==$state->name) selected @endif>{{ $state->name }}</option>
                                    @endforeach
                                </select>
                                @error('state')
                                <span class="text-danger">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="pin_code">Pin Code<span> *</span></label>
                                <input class="form-control" type="text" value="{{ old('pin_code') }}" placeholder="XXXXXX" id="pin_code" name="pin_code" required>
                                @error('pin_code')
                                <span class="text-danger">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="country">Country<span> *</span></label>
                                <input class="form-control" type="text" value="India" readonly id="country" name="country" required>
                                @error('country')
                                <span class="text-danger">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="hospital_logo">Hospital Logo</label>
                                <input class="form-control" type="file" id="hospital_logo" accept="image/*" name="hospital_logo">
                                @error('hospital_logo')
                                <span class="text-danger">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="password">Password<span> *</span></label>
                                <input class="form-control" type="password" value="" placeholder="Enter Password" id="password" name="password" required>
                                @error('password')
                                <span class="text-danger">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="password_confirmation">Confirm Password<span> *</span></label>
                                <input class="form-control" type="password" value="" placeholder="Enter Confirm Password" id="password_confirmation" name="password_confirmation" required>
                                @error('password_confirmation')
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
<!-- calendar js-->
<script src="{{ asset('public/assets/js/select2/select2-custom.js') }}"></script>
<script src="{{ asset('public/assets/js/bookmark/jquery.validate.min.js') }}"></script>
<script src="{{ asset('public/assets/js/custom-validation/validation.js') }}"></script>
<script src="{{ asset('public/assets/js/cleave/cleave.min.js') }}"></script>
<script>
    $(document).ready(function() {
        //Mobile Number
        var cleave = new Cleave("#mobile_number", {
            delimiters: ["(", ")", "-"],
            blocks: [0, 3, 3, 4],
            numericOnly: true,
            uppercase: true,
        });

        //Contact Person Mobile Number
        var cleave = new Cleave("#contact_person_number", {
            delimiters: ["(", ")", "-"],
            blocks: [0, 3, 3, 4],
            numericOnly: true,
            uppercase: true,
        });

        //ZIP Code
        var cleave = new Cleave("#pin_code", {
            delimiters: [],
            blocks: [6],
            numericOnly: true,
            uppercase: true,
        });
    });

    $('#type').on('change', function() {
        $('.showtype').text($(this).val());
    });

</script>
@endsection