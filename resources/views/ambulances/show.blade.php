@extends('layouts.panel.master')

@section('main_content')
<div class="container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-6">
                <h4>Show Ambulance</h4>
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
                    <li class="breadcrumb-item">Ambulances</li>
                    <li class="breadcrumb-item active">Show Ambulance</li>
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
                    <a class="btn btn-primary btn-sm" href="{{ route('ambulances.index') }}"><i class="fa fa-arrow-left"></i> Back</a>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="registration_number">Registration Number</label>
                            <input class="form-control" type="text" value="{{ $ambulance->registration_number }}" id="registration_number" name="registration_number" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="model">Model</label>
                            <input class="form-control" type="text" value="{{ $ambulance->model }}" id="model" name="model" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="making_year">Making Year</label>
                            <input class="form-control" type="text" value="{{ $ambulance->making_year }}" id="making_year" name="making_year" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="fuel">Fuel</label>
                            <input class="form-control" type="text" value="{{ $ambulance->fuel }}" id="fuel" name="fuel" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="remark">Remark</label>
                            <input class="form-control" type="text" value="{{ $ambulance->remark }}" id="remark" name="remark" readonly>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection