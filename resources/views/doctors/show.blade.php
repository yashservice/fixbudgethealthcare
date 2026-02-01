@extends('layouts.panel.master')

@section('main_content')
<div class="container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-6">
                <h4>Show Doctor</h4>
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
                    <li class="breadcrumb-item active">Show Doctor</li>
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
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="hospital_name">Hospital</label>
                            <input class="form-control" type="text" value="{{ $doctor->hospital_name }}" id="hospital_name" name="hospital_name" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="department_name">Department</label>
                            <input class="form-control" type="text" value="{{ $doctor->department_name }}" id="department_name" name="department_name" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="name">Name</label>
                            <input class="form-control" type="text" value="{{ $doctor->name }}" id="name" name="name" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="mobile_number">Mobile Number</label>
                            <input class="form-control" type="text" value="{{ $doctor->mobile_number }}" id="mobile_number" name="mobile_number" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="designation_name">Designation</label>
                            <input class="form-control" type="text" value="{{ $doctor->designation_name }}" id="designation_name" name="designation_name" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="specialty">Specialty</label>
                            <input class="form-control" type="text" value="{{ $doctor->specialty }}" id="specialty" name="specialty" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="appointment_fees">Appointment Fees<span> *</span></label>
                            <input class="form-control" type="text" value="{{ $doctor->appointment_fees }}" id="appointment_fees" name="appointment_fees" readonly>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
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
    });
</script>
@endsection