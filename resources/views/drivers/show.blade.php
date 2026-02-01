@extends('layouts.panel.master')

@section('main_content')
<div class="container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-6">
                <h4>Show Driver</h4>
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
                    <li class="breadcrumb-item">Drivers</li>
                    <li class="breadcrumb-item active">Show Driver</li>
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
                    <a class="btn btn-primary btn-sm" href="{{ route('drivers.index') }}"><i class="fa fa-arrow-left"></i> Back</a>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="name">Name</label>
                            <input class="form-control" type="text" value="{{ $driver->name }}" id="name" name="name" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="father_name">Father Name</label>
                            <input class="form-control" type="text" value="{{ $driver->father_name }}" id="father_name" name="father_name" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="mobile_number">Mobile Number</label>
                            <input class="form-control" type="text" value="{{ $driver->mobile_number }}" id="mobile_number" name="mobile_number" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="aadhar_card_number">Aadhar Card Number</label>
                            <input class="form-control" type="text" value="{{ $driver->aadhar_card_number }}" id="aadhar_card_number" name="aadhar_card_number" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="address">Address</label>
                            <input class="form-control" type="text" value="{{ $driver->address }}" id="address" name="address" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="experience">Experience</label>
                            <input class="form-control" type="text" value="{{ $driver->experience }}" id="experience" name="experience" readonly>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection