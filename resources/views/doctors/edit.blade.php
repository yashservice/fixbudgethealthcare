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
                <h4>Edit Doctor</h4>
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
                    <li class="breadcrumb-item">Doctors</li>
                    <li class="breadcrumb-item active">Edit Doctor</li>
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
                    <a class="btn btn-primary btn-sm" href="{{ route('doctors.index') }}"><i class="fa fa-arrow-left"></i> Back</a>
                </div>
                <div class="card-body">
                    <form action="{{ route('doctors.update', $doctor->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="hospital_id">Hospital<span> *</span></label>
                                <select class="form-control" id="hospital_id" name="hospital_id" required>
                                    <option value="">Select Hospital</option>
                                    @foreach($hospitals as $hospital)
                                    <option value="{{ $hospital->id }}" @if($doctor->hospital_id==$hospital->id) selected @endif>{{ $hospital->name }}</option>
                                    @endforeach
                                </select>
                                @error('hospital_id')
                                <span class="text-danger">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="department_id">Department<span> *</span></label>
                                <select class="form-control" id="department_id" name="department_id" required>
                                    <option value="">Select Department</option>
                                    @foreach($departments as $department)
                                    <option value="{{ $department->id }}" @if($doctor->department_id==$department->id) selected @endif>{{ $department->name }}</option>
                                    @endforeach
                                </select>
                                @error('department_id')
                                <span class="text-danger">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="name">Name<span> *</span></label>
                                <input class="form-control" type="text" value="{{ $doctor->name }}" placeholder="Enter Name" id="name" name="name" required>
                                @error('name')
                                <span class="text-danger">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="mobile_number">Mobile Number<span> *</span></label>
                                <input class="form-control" type="text" value="{{ $doctor->mobile_number }}" placeholder="(xxx)xxx-xxxx" id="mobile_number" name="mobile_number" required>
                                @error('mobile_number')
                                <span class="text-danger">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="designation_id">Designation<span> *</span></label>
                                <select class="form-control" id="designation_id" name="designation_id" required>
                                    <option value="">Select Designation</option>
                                    @foreach($designations as $designation)
                                    <option value="{{ $designation->id }}" @if($doctor->designation_id==$designation->id) selected @endif>{{ $designation->name }}</option>
                                    @endforeach
                                </select>
                                @error('designation_id')
                                <span class="text-danger">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="specialty">Specialty<span> *</span></label>
                                <input class="form-control" type="text" value="{{ $doctor->specialty }}" placeholder="Enter Specialty" id="specialty" name="specialty" required>
                                @error('specialty')
                                <span class="text-danger">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="appointment_fees">Appointment Fees<span> *</span></label>
                                <input class="form-control" type="text" value="{{ $doctor->appointment_fees }}" placeholder="Enter Appointment Fees" id="appointment_fees" name="appointment_fees" required>
                                @error('appointment_fees')
                                <span class="text-danger">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <div class="col-12 mt-3 text-center">
                                <button type="submit" class="btn btn-primary">{{ __('Update') }}</button>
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

        //ZIP Code
        var cleave = new Cleave("#zip_code", {
            delimiters: [],
            blocks: [6],
            numericOnly: true,
            uppercase: true,
        });
    });
</script>
@endsection