@extends('layouts.panel.master')

@section('main_content')
<div class="container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-6">
                <h4>Show Agent</h4>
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
                    <li class="breadcrumb-item">Agents</li>
                    <li class="breadcrumb-item active">Show Agent</li>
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
                    <a class="btn btn-primary btn-sm" href="{{ route('agents.index') }}"><i class="fa fa-arrow-left"></i> Back</a>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="name">Name<span> *</span></label>
                            <input class="form-control" type="text" value="{{ $agent->name }}" id="name" name="name" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="father_name">Father Name<span> *</span></label>
                            <input class="form-control" type="text" value="{{ $agent->father_name }}" id="father_name" name="father_name" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="email">Email <small>(using panel access)</small><span> *</span></label>
                            <input class="form-control" type="email" value="{{ $agent->email }}" id="email" name="email" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="mobile_number">Mobile Number<span> *</span></label>
                            <input class="form-control" type="text" value="{{ $agent->mobile_number }}" id="mobile_number" name="mobile_number" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="address">Address<span> *</span></label>
                            <input class="form-control" type="text" value="{{ $agent->address }}" id="address" name="address" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="city">City<span> *</span></label>
                            <input class="form-control" type="text" value="{{ $agent->city }}" id="city" name="city" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="state">State<span> *</span></label>
                            <input class="form-control" type="text" value="{{ $agent->state }}" id="state" name="state" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="zip_code">ZIP Code<span> *</span></label>
                            <input class="form-control" type="text" value="{{ $agent->zip_code }}" id="zip_code" name="zip_code" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="country">Country<span> *</span></label>
                            <input class="form-control" type="text" value="India" id="country" name="country" readonly>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection