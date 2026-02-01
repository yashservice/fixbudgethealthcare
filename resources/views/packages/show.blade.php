@extends('layouts.panel.master')

@section('main_content')
<div class="container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-6">
                <h4>Show Package</h4>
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
                    <li class="breadcrumb-item">Packages</li>
                    <li class="breadcrumb-item active">Show Package</li>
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
                    <a class="btn btn-primary btn-sm" href="{{ route('packages.index') }}"><i class="fa fa-arrow-left"></i> Back</a>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="department_name">Department Name</label>
                            <input class="form-control" type="text" value="{{ $package->department_name }}" id="department_name" name="department_name" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="name">Package Name</label>
                            <input class="form-control" type="text" value="{{ $package->name }}" id="name" name="name" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="description">Description</label>
                            <input class="form-control" type="text" value="{{ $package->description }}" id="description" name="description" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="rate">Rate</label>
                            <input class="form-control" type="text" value="{{ $package->rate }}" id="rate" name="rate" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="commission_type">Commission Type</label>
                            <input class="form-control" type="text" value="{{ $package->commission_type }}" id="commission_type" name="commission_type" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="commission_value">Commission Value</label>
                            <input class="form-control" type="text" value="{{ $package->commission_value }}" id="commission_value" name="commission_value" readonly>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection